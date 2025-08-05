<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voyage;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Client;
use App\Services\VoyageCreationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoyageController extends Controller
{
    protected $voyageCreationService;

    public function __construct(VoyageCreationService $voyageCreationService)
    {
        $this->voyageCreationService = $voyageCreationService;
    }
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
            // Remove id_facture from required fields - it will be auto-generated
            'date_recu' => 'required|date',
            'tracteur_matricule' => 'nullable|string|max:255',
            'sr_matricule' => 'nullable|string|max:255',
            'fournisseur_id' => 'required|exists:clients,id',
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
            // Optional: allow manual id_facture override for special cases
            'id_facture' => 'nullable|string|max:255',
        ]);

        try {
            // Additional validation for manual id_facture if provided
            if (!empty($validated['id_facture'])) {
                // Check if the provided ID already exists
                $existingVoyage = Voyage::where('id_facture', $validated['id_facture'])->first();
                if ($existingVoyage) {
                    return response()->json([
                        'message' => 'Validation failed',
                        'errors' => [
                            'id_facture' => ['Ce numéro de facture existe déjà.']
                        ]
                    ], 422);
                }
                
                // Validate format if provided manually
                if (!preg_match('/^FAC-\d{8}-\d{4}$/', $validated['id_facture'])) {
                    return response()->json([
                        'message' => 'Validation failed',
                        'errors' => [
                            'id_facture' => ['Le format du numéro de facture doit être FAC-YYYYMMDD-XXXX.']
                        ]
                    ], 422);
                }
            }

            // Use VoyageCreationService for proper ID generation and creation
            $voyage = $this->voyageCreationService->createVoyage($validated);

            return response()->json([
                'message' => 'Voyage créé avec succès',
                'data' => $voyage
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création du voyage',
                'error' => $e->getMessage()
            ], 500);
        }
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
            'fournisseur_id' => 'nullable|exists:clients,id',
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
     * Update voyage status
     */
    public function updateStatus(Request $request, Voyage $voyage)
    {
        $request->validate([
            'status' => 'required|string|in:initial,attribue,recu_attribution,decrochage,reception_cmr,complet,cancelled'
        ]);

        $voyage->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Statut du voyage mis à jour avec succès',
            'data' => $voyage->load(['fournisseur', 'sous_traitant', 'vehicle', 'driver'])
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
