<?php

namespace App\Http\Controllers;

use App\Models\Voyage;
use App\Models\User;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VoyageController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        if ($user && $user->role && $user->role->name === 'admin') {
            $data = $this->getAdminDashboardData();
        } else {
            $data = $this->getSousTraitantDashboardData($user ? $user->id : null);
        }

        return view('dashboard', $data);
    }

    private function getAdminDashboardData()
    {
        return [
            'totalVoyages' => Voyage::count(),
            'activeVoyages' => Voyage::whereNotIn('status', ['complet'])->count(),
            'pendingValidations' => Voyage::where('status', 'reception_cmr')->count(),
            'completedVoyages' => Voyage::where('status', 'complet')->count(),
            'recentVoyages' => Voyage::with(['fournisseur', 'sous_traitant'])
                                     ->latest('date_recu')
                                     ->take(5)
                                     ->get(),
            'totalUsers' => User::count(),
            'totalClients' => Client::count(),
        ];
    }

    private function getSousTraitantDashboardData($userId)
    {
        return [
            'totalVoyages' => Voyage::where('sous_traitant_id', $userId)->count(),
            'activeVoyages' => Voyage::where('sous_traitant_id', $userId)
                                     ->whereNotIn('status', ['complet'])
                                     ->count(),
            'pendingValidations' => Voyage::where('sous_traitant_id', $userId)
                                          ->where('status', 'reception_cmr')
                                          ->count(),
            'completedVoyages' => Voyage::where('sous_traitant_id', $userId)
                                        ->where('status', 'complet')
                                        ->count(),
            'recentVoyages' => Voyage::where('sous_traitant_id', $userId)
                                     ->with(['fournisseur'])
                                     ->latest('date_recu')
                                     ->take(5)
                                     ->get(),
            'totalUsers' => 1,
            'totalClients' => 1,
        ];
    }

    public function index()
    {
        $userId = Auth::id();
        $user = Auth::user();

        $voyages = Voyage::query()
            ->when($user && $user->role && $user->role->name !== 'admin', fn($q) => $q->where('sous_traitant_id', $userId))
            ->latest('date_recu')
            ->paginate(10);

        return view('voyages.index', compact('voyages'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $drivers = User::whereHas('role', fn($q) => $q->where('name', 'sous_traitant'))->get();
        $suppliers = User::whereHas('role', fn($q) => $q->where('name', 'fournisseur'))->get();
        // Get clients from the clients table directly
        $clients = Client::all();

        return view('voyages.create', compact('drivers', 'suppliers', 'clients'));
    }

    /**
     * Store a new voyage
     */
    public function store(\App\Http\Requests\Voyage\CreateVoyageRequest $request)
    {
        $validated = $request->validated();

        // Removed manual json_encode, handled by model casts
        $validated['special_refrigerated'] = $validated['special_refrigerated'] ?? false;
        $validated['special_dangerous'] = $validated['special_dangerous'] ?? false;
        $validated['special_fragile'] = $validated['special_fragile'] ?? false;
        if (isset($validated['driver_id'])) {
            $validated['sous_traitant_id'] = $validated['driver_id'];
        }
        
        // Handle vehicle assignment
        if (isset($validated['vehicle_id']) && $validated['vehicle_id']) {
            // Store vehicle assignment info
            $validated['assigned_vehicle_id'] = $validated['vehicle_id'];
            $validated['vehicle_owner_type'] = $validated['vehicle_owner_type'] ?? null;
        }
        
        // Set default status fields if not provided
        $validated['status'] = $validated['status'] ?? Voyage::STATUS_INITIAL;
        $validated['status_doc'] = $validated['status_doc'] ?? Voyage::DOC_PUBLISHED;
        $validated['status_div'] = $validated['status_div'] ?? Voyage::DIV_NOT_CONFIRMED;
        $validated['status_voyage'] = $validated['status_voyage'] ?? Voyage::VOYAGE_INITIAL;

        $voyage = Voyage::create($validated);

        // Create notification for the selected driver
        if (isset($validated['driver_id'])) {
            \App\Models\Notification::create([
                'user_id' => $validated['driver_id'],
                'voyage_id' => $voyage->id,
                'message' => 'Un nouveau voyage vous a été assigné. Numéro de facture: ' . $voyage->id_facture,
            ]);
        }

        return redirect()->route('voyages.index')->with('success', 'Voyage créé avec succès.');
    }

    /**
     * Vérifie la validité d'une étape métier
     */
    private function abortIfInvalidStage($condition, $message)
    {
        return $condition ? null : redirect()->back()->withErrors($message);
    }

    /**
     * Assigner un sous-traitant et gérer les pièces jointes
     */
    public function assignSousTraitant(Request $request, Voyage $voyage)
    {
        $request->validate([
            'sous_traitant_id' => 'required|exists:users,id',
            'attachments.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $abort = $this->abortIfInvalidStage($voyage->canBeAssigned(), 'Voyage cannot be assigned at this stage.');
        if ($abort) {
            return $abort;
        }

        $voyage->assignToSousTraitant($request->sous_traitant_id);

        // Handle attachments upload
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if (!Str::startsWith($file->getMimeType(), 'image/') && $file->getMimeType() !== 'application/pdf') {
                    return redirect()->back()->withErrors('Fichier non autorisé.');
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

        return redirect()->route('voyages.show', $voyage)->with('success', 'Voyage assigned successfully.');
    }

    /**
     * Show a voyage
     */
    public function show(Voyage $voyage)
    {
        /** @var \App\Models\Voyage $voyage */
        return view('voyages.show', compact('voyage'));
    }

    /**
     * Show edit form
     */
    public function edit(Voyage $voyage)
    {
        /** @var \App\Models\Voyage $voyage */
        $drivers = User::whereHas('role', fn($q) => $q->where('name', 'driver'))->get();
        return view('voyages.edit', compact('voyage', 'drivers'));
    }

    /**
     * Update a voyage
     */
    public function update(\App\Http\Requests\Voyage\UpdateVoyageRequest $request, Voyage $voyage)
    {
        /** @var \App\Models\Voyage $voyage */
        $validated = $request->validated();

        $voyage->update($validated);

        return redirect()->route('voyages.index')->with('success', 'Voyage updated successfully.');
    }

    /**
     * Delete a voyage
     */
    public function destroy(Voyage $voyage)
    {
        $voyage->delete();
        return redirect()->route('voyages.index')->with('success', 'Voyage deleted successfully.');
    }

    /**
     * Validate attribution
     */
    public function validateAttribution(Voyage $voyage)
    {
        if (!$voyage->canValidateAttribution()) {
            return redirect()->back()->withErrors('Voyage attribution cannot be validated at this stage.');
        }

        $voyage->validateAttribution();

        return redirect()->route('voyages.show', $voyage)->with('success', 'Attribution validated successfully.');
    }

    /**
     * Validate decrochage and handle attachments
     */
    public function validateDecrochage(Request $request, Voyage $voyage)
    {
        $request->validate([
            'attachments.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if (!$voyage->canValidateDecrochage()) {
            return redirect()->back()->withErrors('Decrochage cannot be validated at this stage.');
        }

        $voyage->validateDecrochage();

        // Handle attachments upload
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

        return redirect()->route('voyages.show', $voyage)->with('success', 'Decrochage validated successfully.');
    }

    /**
     * Validate CMR reception
     */
    public function validateCmrReception(Request $request, Voyage $voyage, $type)
    {
        if (!in_array($type, ['cmr1', 'cmr2'])) {
            return redirect()->back()->withErrors('Invalid CMR type.');
        }

        if (!$voyage->canValidateCmr()) {
            return redirect()->back()->withErrors('CMR reception cannot be validated at this stage.');
        }

        $voyage->validateCmrReception($type);

        return redirect()->route('voyages.show', $voyage)->with('success', 'CMR reception validated successfully.');
    }
}
