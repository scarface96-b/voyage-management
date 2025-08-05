<?php

namespace App\Services;

use App\Models\Voyage;
use App\Models\Notification;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoyageService
{
    public function createVoyage(array $data): Voyage
    {
        $data['special_refrigerated'] = $data['special_refrigerated'] ?? false;
        $data['special_dangerous'] = $data['special_dangerous'] ?? false;
        $data['special_fragile'] = $data['special_fragile'] ?? false;
        if (isset($data['driver_id'])) {
            $data['sous_traitant_id'] = $data['driver_id'];
        }
        
        if (isset($data['vehicle_id']) && $data['vehicle_id']) {
            $data['assigned_vehicle_id'] = $data['vehicle_id'];
            $data['vehicle_owner_type'] = $data['vehicle_owner_type'] ?? null;
        }
        
        $data['status'] = $data['status'] ?? Voyage::STATUS_INITIAL;
        $data['status_doc'] = $data['status_doc'] ?? Voyage::DOC_PUBLISHED;
        $data['status_div'] = $data['status_div'] ?? Voyage::DIV_NOT_CONFIRMED;
        $data['status_voyage'] = $data['status_voyage'] ?? Voyage::VOYAGE_INITIAL;

        $voyage = Voyage::create($data);

        if (isset($data['driver_id'])) {
            Notification::create([
                'user_id' => $data['driver_id'],
                'voyage_id' => $voyage->id,
                'message' => 'Un nouveau voyage vous a été assigné. Numéro de facture: ' . $voyage->id_facture,
            ]);
        }

        return $voyage;
    }

    public function assignSousTraitant(Voyage $voyage, Request $request): ?string
    {
        if (!$voyage->canBeAssigned()) {
            return 'Voyage cannot be assigned at this stage.';
        }

        $voyage->assignToSousTraitant($request->sous_traitant_id);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if (!Str::startsWith($file->getMimeType(), 'image/') && $file->getMimeType() !== 'application/pdf') {
                    return 'Fichier non autorisé.';
                }
                $path = $file->store('voyage_attachments', 'public');
                $voyage->attachments()->create([
                    'file_path'   => $path,
                    'file_name'   => $file->getClientOriginalName(),
                    'file_size'   => $file->getSize(),
                    'mime_type'   => $file->getMimeType(),
                    'uploaded_by' => Auth::id(),
                    'uploaded_at' => now(),
                ]);
            }
        }

        return null;
    }

    public function validateAttribution(Voyage $voyage): bool
    {
        if (!$voyage->canValidateAttribution()) {
            return false;
        }

        $voyage->validateAttribution();

        return true;
    }

    public function validateDecrochage(Voyage $voyage, Request $request): ?string
    {
        if (!$voyage->canValidateDecrochage()) {
            return 'Decrochage cannot be validated at this stage.';
        }

        $voyage->validateDecrochage();

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('voyage_attachments', 'public');
                $voyage->attachments()->create([
                    'file_path'   => $path,
                    'file_name'   => $file->getClientOriginalName(),
                    'file_size'   => $file->getSize(),
                    'mime_type'   => $file->getMimeType(),
                    'uploaded_by' => Auth::id(),
                    'uploaded_at' => now(),
                ]);
            }
        }

        return null;
    }

    public function validateCmrReception(Voyage $voyage, string $type): bool
    {
        if (!in_array($type, ['cmr1', 'cmr2'])) {
            return false;
        }

        if (!$voyage->canValidateCmr()) {
            return false;
        }

        $voyage->validateCmrReception($type);

        return true;
    }
}
