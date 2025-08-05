<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;

class VehicleControllerImproved extends Controller
{
    /**
     * Display a listing of the vehicles.
     */
    public function index()
    {
        $vehicles = Vehicle::with(['clientOwner', 'userOwner'])
                          ->orderBy('created_at', 'desc')
                          ->paginate(15);
        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create()
    {
        $clients = Client::active()->orderBy('name')->get();
        $subcontractors = User::whereHas('role', function($q) {
            $q->where('name', 'sous_traitant');
        })->orderBy('name')->get();
        
        return view('vehicles.create', compact('clients', 'subcontractors'));
    }

    /**
     * Store a newly created vehicle in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255|unique:vehicles,registration_number',
            'license_plate' => 'nullable|string|max:255',
            'type' => 'required|in:truck,van,trailer,semi_trailer',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'capacity' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,in_use,maintenance,out_of_service',
            'owner_type' => 'required|in:company,client,subcontractor',
            'owner_id' => 'nullable|integer',
            'fuel_type' => 'nullable|in:diesel,gasoline,electric,hybrid',
            'gps_enabled' => 'boolean',
            'gps_device_id' => 'nullable|string|max:255',
            'mileage' => 'nullable|integer|min:0',
            'last_maintenance' => 'nullable|date',
            'next_maintenance' => 'nullable|date|after:last_maintenance',
            'insurance_expiry' => 'nullable|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Validate owner_id based on owner_type
        if ($validated['owner_type'] === 'client') {
            $request->validate([
                'owner_id' => 'required|exists:clients,id'
            ]);
        } elseif ($validated['owner_type'] === 'subcontractor') {
            $request->validate([
                'owner_id' => 'required|exists:users,id'
            ]);
        } else {
            // For company vehicles, owner_id should be null
            $validated['owner_id'] = null;
        }

        // Set default values
        $validated['gps_enabled'] = $request->has('gps_enabled');
        $validated['status'] = $validated['status'] ?? Vehicle::STATUS_AVAILABLE;
        $validated['fuel_type'] = $validated['fuel_type'] ?? Vehicle::FUEL_DIESEL;

        $vehicle = Vehicle::create($validated);

        $ownerInfo = $this->getOwnerInfo($vehicle);
        
        return redirect()->route('vehicles.index')
                        ->with('success', "Véhicule '{$vehicle->name}' créé avec succès pour {$ownerInfo}.");
    }

    /**
     * Display the specified vehicle.
     */
    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['clientOwner', 'userOwner', 'voyages', 'trackingRecords']);
        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified vehicle.
     */
    public function edit(Vehicle $vehicle)
    {
        $clients = Client::active()->orderBy('name')->get();
        $subcontractors = User::whereHas('role', function($q) {
            $q->where('name', 'sous_traitant');
        })->orderBy('name')->get();
        
        return view('vehicles.edit', compact('vehicle', 'clients', 'subcontractors'));
    }

    /**
     * Update the specified vehicle in storage.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255|unique:vehicles,registration_number,' . $vehicle->id,
            'license_plate' => 'nullable|string|max:255',
            'type' => 'required|in:truck,van,trailer,semi_trailer',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'capacity' => 'nullable|numeric|min:0',
            'status' => 'required|in:available,in_use,maintenance,out_of_service',
            'owner_type' => 'required|in:company,client,subcontractor',
            'owner_id' => 'nullable|integer',
            'fuel_type' => 'nullable|in:diesel,gasoline,electric,hybrid',
            'gps_enabled' => 'boolean',
            'gps_device_id' => 'nullable|string|max:255',
            'mileage' => 'nullable|integer|min:0',
            'last_maintenance' => 'nullable|date',
            'next_maintenance' => 'nullable|date|after:last_maintenance',
            'insurance_expiry' => 'nullable|date|after:today',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Validate owner_id based on owner_type
        if ($validated['owner_type'] === 'client') {
            $request->validate([
                'owner_id' => 'required|exists:clients,id'
            ]);
        } elseif ($validated['owner_type'] === 'subcontractor') {
            $request->validate([
                'owner_id' => 'required|exists:users,id'
            ]);
        } else {
            $validated['owner_id'] = null;
        }

        $validated['gps_enabled'] = $request->has('gps_enabled');

        $vehicle->update($validated);

        $ownerInfo = $this->getOwnerInfo($vehicle);

        return redirect()->route('vehicles.index')
                        ->with('success', "Véhicule '{$vehicle->name}' mis à jour avec succès ({$ownerInfo}).");
    }

    /**
     * Remove the specified vehicle from storage.
     */
    public function destroy(Vehicle $vehicle)
    {
        $vehicleName = $vehicle->name;
        $ownerInfo = $this->getOwnerInfo($vehicle);
        
        $vehicle->delete();

        return redirect()->route('vehicles.index')
                        ->with('success', "Véhicule '{$vehicleName}' supprimé avec succès ({$ownerInfo}).");
    }

    /**
     * Get vehicles for a specific client (API endpoint)
     */
    public function getClientVehicles($clientId)
    {
        $vehicles = Vehicle::ownedByClient($clientId)
                          ->available()
                          ->get(['id', 'name', 'registration_number', 'type', 'brand', 'model']);
        
        return response()->json([
            'success' => true,
            'vehicles' => $vehicles,
            'count' => $vehicles->count()
        ]);
    }

    /**
     * Get available vehicles for voyage assignment
     */
    public function getAvailableVehicles(Request $request)
    {
        $query = Vehicle::available();
        
        // Filter by owner type if specified
        if ($request->has('owner_type')) {
            switch ($request->owner_type) {
                case 'client':
                    $query->clientVehicles();
                    if ($request->has('client_id')) {
                        $query->ownedByClient($request->client_id);
                    }
                    break;
                case 'company':
                    $query->companyVehicles();
                    break;
                case 'subcontractor':
                    $query->subcontractorVehicles();
                    if ($request->has('subcontractor_id')) {
                        $query->ownedBySubcontractor($request->subcontractor_id);
                    }
                    break;
            }
        }
        
        $vehicles = $query->with(['clientOwner', 'userOwner'])
                         ->orderBy('name')
                         ->get();
        
        return response()->json([
            'success' => true,
            'vehicles' => $vehicles->map(function($vehicle) {
                return [
                    'id' => $vehicle->id,
                    'name' => $vehicle->name,
                    'registration_number' => $vehicle->registration_number,
                    'type' => $vehicle->type,
                    'brand' => $vehicle->brand,
                    'model' => $vehicle->model,
                    'owner_type' => $vehicle->owner_type,
                    'owner_name' => $this->getOwnerName($vehicle),
                    'display_name' => $vehicle->display_name
                ];
            })
        ]);
    }

    /**
     * Create a vehicle for a specific client (API endpoint)
     */
    public function createClientVehicle(Request $request, $clientId)
    {
        // Verify client exists
        $client = Client::findOrFail($clientId);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255|unique:vehicles,registration_number',
            'license_plate' => 'nullable|string|max:255',
            'type' => 'required|in:truck,van,trailer,semi_trailer',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'capacity' => 'nullable|numeric|min:0',
            'fuel_type' => 'nullable|in:diesel,gasoline,electric,hybrid',
            'gps_enabled' => 'boolean',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Set client as owner
        $validated['owner_type'] = Vehicle::OWNER_CLIENT;
        $validated['owner_id'] = $clientId;
        $validated['status'] = Vehicle::STATUS_AVAILABLE;
        $validated['gps_enabled'] = $request->has('gps_enabled') || $request->gps_enabled === true;

        $vehicle = Vehicle::create($validated);

        return response()->json([
            'success' => true,
            'message' => "Véhicule créé avec succès pour le client {$client->name}",
            'vehicle' => [
                'id' => $vehicle->id,
                'name' => $vehicle->name,
                'registration_number' => $vehicle->registration_number,
                'client' => [
                    'id' => $client->id,
                    'name' => $client->name
                ]
            ]
        ], 201);
    }

    /**
     * Get owner information for display
     */
    private function getOwnerInfo(Vehicle $vehicle): string
    {
        switch ($vehicle->owner_type) {
            case Vehicle::OWNER_CLIENT:
                $client = $vehicle->clientOwner;
                return $client ? "Client: {$client->name}" : 'Client inconnu';
            case Vehicle::OWNER_SUBCONTRACTOR:
                $user = $vehicle->userOwner;
                return $user ? "Sous-traitant: {$user->name}" : 'Sous-traitant inconnu';
            case Vehicle::OWNER_COMPANY:
            default:
                return 'Entreprise';
        }
    }

    /**
     * Get owner name for API responses
     */
    private function getOwnerName(Vehicle $vehicle): ?string
    {
        switch ($vehicle->owner_type) {
            case Vehicle::OWNER_CLIENT:
                return $vehicle->clientOwner?->name;
            case Vehicle::OWNER_SUBCONTRACTOR:
                return $vehicle->userOwner?->name;
            case Vehicle::OWNER_COMPANY:
            default:
                return 'Entreprise';
        }
    }
}
