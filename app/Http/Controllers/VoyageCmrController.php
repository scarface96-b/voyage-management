<?php

namespace App\Http\Controllers;

use App\Models\Voyage;
use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VoyageCmrController extends Controller
{
    /**
     * Show CMR upload form for drivers
     */
    public function show(Voyage $voyage)
    {
        // Check if user is the assigned driver or admin
        if (!Auth::user()->isAdmin() && $voyage->sous_traitant_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à ce voyage.');
        }

        return view('voyages.cmr-upload', compact('voyage'));
    }

    /**
     * Store CMR document uploaded by driver
     */
    public function storeCmr(Request $request, Voyage $voyage)
    {
        // Check if user is the assigned driver or admin
        if (!Auth::user()->isAdmin() && $voyage->sous_traitant_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier ce voyage.');
        }

        $request->validate([
            'cmr_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'cmr_type' => 'required|in:cmr1,cmr2',
            'notes' => 'nullable|string|max:500'
        ]);

        try {
            // Store the file
            $file = $request->file('cmr_file');
            $filename = 'cmr_' . $voyage->id . '_' . $request->cmr_type . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('cmr_documents', $filename, 'public');

            // Create attachment record
            Attachment::create([
                'voyage_id' => $voyage->id,
                'user_id' => Auth::id(),
                'type' => Attachment::TYPE_RECEPTION_CMR,
                'filename' => $file->getClientOriginalName(),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'notes' => $request->notes
            ]);

            // Update voyage CMR status
            if ($request->cmr_type === 'cmr1') {
                $voyage->update([
                    'cmr1_status' => 'received',
                    'cmr1_received_at' => now()
                ]);
            } else {
                $voyage->update([
                    'cmr2_status' => 'received',
                    'cmr2_received_at' => now()
                ]);
            }

            // Check if voyage should be marked as complete
            if ($voyage->cmr1_status === 'received' && 
                ($voyage->type_voyage === 'aller' || $voyage->cmr2_status === 'received')) {
                $voyage->update(['status' => 'complet']);
            }

            return back()->with('success', 'CMR ' . strtoupper($request->cmr_type) . ' téléchargé avec succès!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du téléchargement du CMR: ' . $e->getMessage());
        }
    }

    /**
     * Download CMR document
     */
    public function download(Voyage $voyage, $attachmentId)
    {
        $attachment = Attachment::where('voyage_id', $voyage->id)
                                ->where('id', $attachmentId)
                                ->where('type', Attachment::TYPE_RECEPTION_CMR)
                                ->firstOrFail();

        // Check permissions
        if (!Auth::user()->isAdmin() && $voyage->sous_traitant_id !== Auth::id() && $voyage->fournisseur_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à télécharger ce document.');
        }

        if (!Storage::disk('public')->exists($attachment->path)) {
            abort(404, 'Fichier non trouvé.');
        }

        return Storage::disk('public')->download($attachment->path, $attachment->filename);
    }

    /**
     * Delete CMR document
     */
    public function delete(Voyage $voyage, $attachmentId)
    {
        // Only admin or the uploader can delete
        $attachment = Attachment::where('voyage_id', $voyage->id)
                                ->where('id', $attachmentId)
                                ->where('type', Attachment::TYPE_RECEPTION_CMR)
                                ->firstOrFail();

        if (!Auth::user()->isAdmin() && $attachment->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à supprimer ce document.');
        }

        try {
            // Delete file from storage
            if (Storage::disk('public')->exists($attachment->path)) {
                Storage::disk('public')->delete($attachment->path);
            }

            // Delete attachment record
            $attachment->delete();

            // Update voyage CMR status back to pending
            if (strpos($attachment->filename, 'cmr1') !== false) {
                $voyage->update([
                    'cmr1_status' => 'pending',
                    'cmr1_received_at' => null
                ]);
            } else {
                $voyage->update([
                    'cmr2_status' => 'pending',
                    'cmr2_received_at' => null
                ]);
            }

            return back()->with('success', 'Document CMR supprimé avec succès.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}
