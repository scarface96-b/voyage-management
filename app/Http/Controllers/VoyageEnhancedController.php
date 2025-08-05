<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Voyage\CreateVoyageEnhancedRequest;
use App\Services\VoyageCreationService;
use App\Models\Voyage;
use App\Models\User;
use App\Models\Client;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoyageEnhancedController extends Controller
{
    protected VoyageCreationService $voyageCreationService;

    public function __construct(VoyageCreationService $voyageCreationService)
    {
        $this->voyageCreationService = $voyageCreationService;
    }

    /**
     * Show enhanced create form
     */
    public function create()
    {
        // Récupérer les données nécessaires pour le formulaire
        $drivers = User::whereHas('role', fn($q) => $q->where('name', 'sous_traitant'))
            ->where('status', 'available')
            ->orderBy('name')
            ->get();
            
        $clients = Client::orderBy('name')->get();
        
        $vehicles = Vehicle::where('status', 'available')
            ->with(['owner'])
            ->orderBy('name')
            ->get();

        // Statistiques pour le dashboard
        $stats = $this->voyageCreationService->getCreationStats();

        return view('voyages.create-enhanced', compact('drivers', 'clients', 'vehicles', 'stats'));
    }

    /**
     * Store a new voyage with enhanced features
     */
    public function store(CreateVoyageEnhancedRequest $request)
    {
        try {
            $voyage = $this->voyageCreationService->createVoyage($request->validated());

            return redirect()
                ->route('voyages.show', $voyage)
                ->with('success', 'Voyage créé avec succès avec toutes les fonctionnalités avancées.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => 'Erreur lors de la création du voyage: ' . $e->getMessage()]);
        }
    }

    /**
     * Get available drivers via AJAX
     */
    public function getAvailableDrivers(Request $request)
    {
        $filters = $request->only(['date_depart', 'date_retour', 'special_requirements']);
        $drivers = $this->voyageCreationService->getAvailableDrivers($filters);

        return response()->json([
            'success' => true,
            'data' => $drivers->map(function ($driver) {
                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'email' => $driver->email,
                    'phone' => $driver->phone,
                    'rating' => $driver->rating ?? 0,
                    'experience_years' => $driver->experience_years ?? 0,
                    'status' => $driver->status,
                ];
            })
        ]);
    }

    /**
     * Get available vehicles via AJAX
     */
    public function getAvailableVehicles(Request $request)
    {
        $filters = $request->only(['date_depart', 'date_retour', 'owner_type', 'client_id', 'weight', 'special_requirements']);
        $vehicles = $this->voyageCreationService->getAvailableVehicles($filters);

        return response()->json([
            'success' => true,
            'data' => $vehicles->map(function ($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'name' => $vehicle->name,
                    'registration_number' => $vehicle->registration_number,
                    'type' => $vehicle->type,
                    'brand' => $vehicle->brand,
                    'model' => $vehicle->model,
                    'max_weight' => $vehicle->max_weight,
                    'has_refrigeration' => $vehicle->has_refrigeration ?? false,
                    'owner_type' => $vehicle->owner_type,
                    'owner_name' => $vehicle->owner?->name ?? 'Entreprise',
                    'status' => $vehicle->status,
                ];
            })
        ]);
    }

    /**
     * Validate voyage data via AJAX
     */
    public function validateVoyageData(Request $request)
    {
        $errors = $this->voyageCreationService->validateCreationData($request->all());

        return response()->json([
            'success' => empty($errors),
            'errors' => $errors,
            'message' => empty($errors) ? 'Données valides' : 'Erreurs de validation détectées'
        ]);
    }

    /**
     * Generate CMR number via AJAX
     */
    public function generateCmrNumber()
    {
        $cmrNumber = $this->generateUniqueCmrNumber();

        return response()->json([
            'success' => true,
            'cmr_number' => $cmrNumber
        ]);
    }

    /**
     * Get voyage creation statistics
     */
    public function getCreationStats()
    {
        $stats = $this->voyageCreationService->getCreationStats();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Preview voyage before creation
     */
    public function preview(Request $request)
    {
        $data = $request->all();
        
        // Calculer les informations dérivées
        $preview = [
            'basic_info' => [
                'id_facture' => $data['id_facture'] ?? '',
                'client_name' => Client::find($data['fournisseur_id'] ?? 0)?->name ?? '',
                'type_voyage' => $data['type_voyage'] ?? '',
                'route' => ($data['depart_place_type'] ?? '') . ' → ' . ($data['arrive_place_type'] ?? ''),
            ],
            'financial' => [
                'montant_achat' => $data['montant_achat'] ?? 0,
                'montant_vente' => $data['montant_vente'] ?? 0,
                'benefice' => ($data['montant_vente'] ?? 0) - ($data['montant_achat'] ?? 0),
                'modalites_paiement' => $data['modalites_paiement'] ?? '',
            ],
            'assignments' => [
                'driver_name' => User::find($data['driver_id'] ?? 0)?->name ?? 'Non assigné',
                'vehicle_name' => Vehicle::find($data['vehicle_id'] ?? 0)?->name ?? 'Non assigné',
            ],
            'special_options' => [
                'refrigerated' => !empty($data['special_refrigerated']),
                'dangerous' => !empty($data['special_dangerous']),
                'fragile' => !empty($data['special_fragile']),
                'urgent' => !empty($data['special_urgent']),
            ],
            'timeline' => [
                'date_recu' => $data['date_recu'] ?? '',
                'date_depart' => $data['date_depart'] ?? '',
                'date_retour' => $data['date_retour'] ?? '',
                'echeances' => $data['echeances'] ?? '',
            ]
        ];

        return response()->json([
            'success' => true,
            'preview' => $preview
        ]);
    }

    /**
     * Get route suggestions based on departure and arrival
     */
    public function getRouteSuggestions(Request $request)
    {
        $departure = $request->input('departure');
        $arrival = $request->input('arrival');

        // Ici vous pourriez intégrer avec une API de géolocalisation
        // Pour l'instant, retournons des suggestions basiques
        $suggestions = [
            'estimated_distance' => $this->calculateEstimatedDistance($departure, $arrival),
            'estimated_duration' => $this->calculateEstimatedDuration($departure, $arrival),
            'suggested_stops' => $this->getSuggestedStops($departure, $arrival),
            'route_type' => $this->determineRouteType($departure, $arrival),
        ];

        return response()->json([
            'success' => true,
            'suggestions' => $suggestions
        ]);
    }

    /**
     * Get pricing suggestions based on route and cargo
     */
    public function getPricingSuggestions(Request $request)
    {
        $data = $request->all();
        
        $suggestions = [
            'base_price' => $this->calculateBasePrice($data),
            'fuel_estimate' => $this->calculateFuelEstimate($data),
            'toll_estimate' => $this->calculateTollEstimate($data),
            'special_charges' => $this->calculateSpecialCharges($data),
            'suggested_sale_price' => $this->calculateSuggestedSalePrice($data),
            'profit_margin' => $this->calculateProfitMargin($data),
        ];

        return response()->json([
            'success' => true,
            'suggestions' => $suggestions
        ]);
    }

    /**
     * Generate unique CMR number
     */
    private function generateUniqueCmrNumber(): string
    {
        $prefix = 'CMR';
        $year = date('Y');
        $month = date('m');
        
        $lastCmr = Voyage::where('n_cmr', 'like', "{$prefix}-{$year}{$month}-%")
            ->orderBy('n_cmr', 'desc')
            ->first();
            
        if ($lastCmr) {
            $lastNumber = (int) substr($lastCmr->n_cmr, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return sprintf('%s-%s%s-%04d', $prefix, $year, $month, $nextNumber);
    }

    /**
     * Calculate estimated distance between two points
     */
    private function calculateEstimatedDistance(string $departure, string $arrival): int
    {
        // Implémentation basique - dans un vrai projet, utilisez une API de géolocalisation
        $distances = [
            'Paris-Lyon' => 465,
            'Paris-Marseille' => 775,
            'Lyon-Marseille' => 315,
            'Paris-Toulouse' => 680,
            'Lyon-Toulouse' => 535,
        ];

        $key = $departure . '-' . $arrival;
        return $distances[$key] ?? 500; // Distance par défaut
    }

    /**
     * Calculate estimated duration
     */
    private function calculateEstimatedDuration(string $departure, string $arrival): int
    {
        $distance = $this->calculateEstimatedDistance($departure, $arrival);
        return (int) ($distance / 80); // Vitesse moyenne de 80 km/h
    }

    /**
     * Get suggested stops
     */
    private function getSuggestedStops(string $departure, string $arrival): array
    {
        // Suggestions basiques basées sur les routes communes
        $stops = [
            'Paris-Lyon' => ['Auxerre', 'Chalon-sur-Saône'],
            'Paris-Marseille' => ['Lyon', 'Valence', 'Avignon'],
            'Lyon-Marseille' => ['Valence', 'Montélimar'],
        ];

        $key = $departure . '-' . $arrival;
        return $stops[$key] ?? [];
    }

    /**
     * Determine route type
     */
    private function determineRouteType(string $departure, string $arrival): string
    {
        $distance = $this->calculateEstimatedDistance($departure, $arrival);
        
        if ($distance < 200) return 'local';
        if ($distance < 500) return 'regional';
        return 'national';
    }

    /**
     * Calculate base price
     */
    private function calculateBasePrice(array $data): float
    {
        $baseRate = 1.2; // €/km
        $distance = $this->calculateEstimatedDistance(
            $data['depart_place_type'] ?? '',
            $data['arrive_place_type'] ?? ''
        );
        
        return $distance * $baseRate;
    }

    /**
     * Calculate fuel estimate
     */
    private function calculateFuelEstimate(array $data): float
    {
        $fuelRate = 0.35; // €/km
        $distance = $this->calculateEstimatedDistance(
            $data['depart_place_type'] ?? '',
            $data['arrive_place_type'] ?? ''
        );
        
        return $distance * $fuelRate;
    }

    /**
     * Calculate toll estimate
     */
    private function calculateTollEstimate(array $data): float
    {
        $tollRate = 0.15; // €/km sur autoroute
        $distance = $this->calculateEstimatedDistance(
            $data['depart_place_type'] ?? '',
            $data['arrive_place_type'] ?? ''
        );
        
        return $distance * $tollRate * 0.8; // 80% du trajet sur autoroute
    }

    /**
     * Calculate special charges
     */
    private function calculateSpecialCharges(array $data): array
    {
        $charges = [];
        
        if (!empty($data['special_refrigerated'])) {
            $charges['refrigeration'] = 150;
        }
        
        if (!empty($data['special_dangerous'])) {
            $charges['dangerous_goods'] = 200;
        }
        
        if (!empty($data['special_urgent'])) {
            $charges['urgent_delivery'] = 100;
        }
        
        return $charges;
    }

    /**
     * Calculate suggested sale price
     */
    private function calculateSuggestedSalePrice(array $data): float
    {
        $basePrice = $this->calculateBasePrice($data);
        $fuelEstimate = $this->calculateFuelEstimate($data);
        $tollEstimate = $this->calculateTollEstimate($data);
        $specialCharges = array_sum($this->calculateSpecialCharges($data));
        
        $totalCost = $basePrice + $fuelEstimate + $tollEstimate + $specialCharges;
        
        // Ajouter une marge de 25%
        return $totalCost * 1.25;
    }

    /**
     * Calculate profit margin
     */
    private function calculateProfitMargin(array $data): float
    {
        $salePrice = $data['montant_vente'] ?? $this->calculateSuggestedSalePrice($data);
        $purchasePrice = $data['montant_achat'] ?? $this->calculateBasePrice($data);
        
        if ($purchasePrice == 0) return 0;
        
        return (($salePrice - $purchasePrice) / $purchasePrice) * 100;
    }
}
