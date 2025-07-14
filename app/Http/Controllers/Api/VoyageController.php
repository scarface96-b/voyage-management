<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voyage;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoyageController extends Controller
{
    /**
     * Display a listing of voyages
     */
    public function index(Request $request)
    {
        $query = Voyage::with(['fournisseur', 'sous_traitant', 'vehicle', 'driver']);

        // Filter by user role (only if user is authenticated)
        if (Auth::check() && Auth::user()->role && Auth::user()->role->name !== 'admin') {
            $query->where('sous_traitant_id', Auth::id());
        }

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_facture', 'like', "%{$search}%")
                  ->orWhere('depart_place', 'like', "%{$search}%")
                  ->orWhere('arrive_place', 'like', "%{$search}%");
            });
        }

        $voyages = $query->latest('date_recu')->paginate(15);

        return response()->json([
            'data' => $voyages->items(),
            'meta' => [
                'current_page' => $voyages->currentPage(),
                'last_page' => $voyages->lastPage(),
                'per_page' => $voyages->perPage(),
                'total' => $voyages->total(),
            ]
        ]);
    }

    /**
     * Store a newly created voyage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_facture' => 'required|string|max:255',
            'date_recu' => 'required|date',
            'tracteur_matricule' => 'nullable|string|max:255',
            'sr_matricule' => 'nullable|string|max:255',
            'fournisseur_id' => 'required|exists:users,id',
            'sous_traitant_id' => 'nullable|exists:users,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'driver_id' => 'nullable|exists:users,id',
            'type_voyage' => 'nullable|string|max:255',
            'depart_place' => 'nullable|string|max:255',
            'arrive_place' => 'nullable|string|max:255',
            'depart_place_type' => 'required|string|max:255',
            'arrive_place_type' => 'required|string|max:255',
            'n_cmr' => 'nullable|string|max:255',
            'montant_achat' => 'nullable|numeric|min:0',
            'montant_vente' => 'nullable|numeric|min:0',
            'echeances' => 'nullable|date',
            'modalites_paiement' => 'nullable|string|max:255',
            'n_transaction' => 'nullable|string|max:255',
            'date_paiement' => 'nullable|date',
            'intermediate_stops' => 'nullable|array',
            'cargo_description' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'volume_unit' => 'nullable|string|max:255',
            'special_refrigerated' => 'nullable|boolean',
            'special_dangerous' => 'nullable|boolean',
            'special_fragile' => 'nullable|boolean',
            'date_depart' => 'nullable|date',
            'heure_depart' => 'nullable|string',
            'date_retour' => 'nullable|date',
            'heure_retour' => 'nullable|string',
        ]);

        // Set default values
        $validated['status'] = $validated['status'] ?? Voyage::STATUS_INITIAL;
        $validated['status_doc'] = $validated['status_doc'] ?? Voyage::DOC_PUBLISHED;
        $validated['status_div'] = $validated['status_div'] ?? Voyage::DIV_NOT_CONFIRMED;
        $validated['status_voyage'] = $validated['status_voyage'] ?? Voyage::VOYAGE_INITIAL;

        $voyage = Voyage::create($validated);

        // Create notification for assigned driver
        if (isset($validated['driver_id'])) {
            \App\Models\Notification::create([
                'user_id' => $validated['driver_id'],
                'voyage_id' => $voyage->id,
                'message' => 'Un nouveau voyage vous a été assigné. Numéro de facture: ' . $voyage->id_facture,
            ]);
        }

        return response()->json([
            'message' => 'Voyage créé avec succès',
            'data' => $voyage->load(['fournisseur', 'sous_traitant', 'vehicle', 'driver'])
        ], 201);
    }

    /**
     * Display the specified voyage
     */
    public function show(Voyage $voyage)
    {
        $voyage->load(['fournisseur', 'sous_traitant', 'vehicle', 'driver', 'attachments']);
        
        return response()->json([
            'data' => $voyage
        ]);
    }

    /**
     * Update the specified voyage
     */
    public function update(Request $request, Voyage $voyage)
    {
        $validated = $request->validate([
            'id_facture' => 'sometimes|string|max:255',
            'date_recu' => 'sometimes|date',
            'tracteur_matricule' => 'nullable|string|max:255',
            'sr_matricule' => 'nullable|string|max:255',
            'fournisseur_id' => 'nullable|exists:users,id',
            'sous_traitant_id' => 'nullable|exists:users,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'driver_id' => 'nullable|exists:users,id',
            'type_voyage' => 'nullable|string|max:255',
            'depart_place' => 'sometimes|string|max:255',
            'arrive_place' => 'sometimes|string|max:255',
            'depart_place_type' => 'nullable|string|max:255',
            'arrive_place_type' => 'nullable|string|max:255',
            'n_cmr' => 'nullable|string|max:255',
            'montant_achat' => 'nullable|numeric|min:0',
            'montant_vente' => 'nullable|numeric|min:0',
            'echeances' => 'nullable|date',
            'modalites_paiement' => 'nullable|string|max:255',
            'n_transaction' => 'nullable|string|max:255',
            'date_paiement' => 'nullable|date',
            'intermediate_stops' => 'nullable|array',
            'cargo_description' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'volume_unit' => 'nullable|string|max:255',
            'special_refrigerated' => 'boolean',
            'special_dangerous' => 'boolean',
            'special_fragile' => 'boolean',
        ]);

        $voyage->update($validated);

        return response()->json([
            'message' => 'Voyage mis à jour avec succès',
            'data' => $voyage->load(['fournisseur', 'sous_traitant', 'vehicle', 'driver'])
        ]);
    }

    /**
     * Remove the specified voyage
     */
    public function destroy(Voyage $voyage)
    {
        $voyage->delete();

        return response()->json([
            'message' => 'Voyage supprimé avec succès'
        ]);
    }

    /**
     * Assign voyage to sous-traitant
     */
    public function assign(Request $request, Voyage $voyage)
    {
        $request->validate([
            'sous_traitant_id' => 'required|exists:users,id',
        ]);

        if (!$voyage->canBeAssigned()) {
            return response()->json([
                'message' => 'Ce voyage ne peut pas être assigné à cette étape'
            ], 422);
        }

        $voyage->assignToSousTraitant($request->sous_traitant_id);

        return response()->json([
            'message' => 'Voyage assigné avec succès',
            'data' => $voyage->load(['sous_traitant'])
        ]);
    }

    /**
     * Validate attribution
     */
    public function validateAttribution(Voyage $voyage)
    {
        if (!$voyage->canValidateAttribution()) {
            return response()->json([
                'message' => 'L\'attribution ne peut pas être validée à cette étape'
            ], 422);
        }

        $voyage->validateAttribution();

        return response()->json([
            'message' => 'Attribution validée avec succès',
            'data' => $voyage
        ]);
    }

    /**
     * Validate decrochage
     */
    public function validateDecrochage(Voyage $voyage)
    {
        if (!$voyage->canValidateDecrochage()) {
            return response()->json([
                'message' => 'Le décrochage ne peut pas être validé à cette étape'
            ], 422);
        }

        $voyage->validateDecrochage();

        return response()->json([
            'message' => 'Décrochage validé avec succès',
            'data' => $voyage
        ]);
    }

    /**
     * Validate CMR reception
     */
    public function validateCmr(Request $request, Voyage $voyage, $type)
    {
        if (!in_array($type, ['cmr1', 'cmr2'])) {
            return response()->json([
                'message' => 'Type de CMR invalide'
            ], 422);
        }

        if (!$voyage->canValidateCmr()) {
            return response()->json([
                'message' => 'La réception CMR ne peut pas être validée à cette étape'
            ], 422);
        }

        $voyage->validateCmrReception($type);

        return response()->json([
            'message' => 'Réception CMR validée avec succès',
            'data' => $voyage
        ]);
    }

    /**
     * Get voyage statistics
     */
    public function statistics()
    {
        $stats = [
            'total' => Voyage::count(),
            'by_status' => Voyage::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
            'revenue_total' => Voyage::sum('montant_vente'),
            'cost_total' => Voyage::sum('montant_achat'),
            'pending_payments' => Voyage::whereNull('date_paiement')->count(),
        ];

        return response()->json($stats);
    }
}
