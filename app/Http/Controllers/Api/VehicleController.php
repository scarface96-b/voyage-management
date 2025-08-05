<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class VehicleController extends Controller
{
    /**
     * Display a listing of vehicles with optional filters.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Vehicle::query();

        // Apply filters if provided
        $filters = ['status', 'type', 'brand'];
        foreach ($filters as $filter) {
            if ($request->filled($filter) && $request->input($filter) !== 'all') {
                $query->where($filter, $request->input($filter));
            }
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->orderBy('created_at', 'desc')
                          ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $vehicles->items(),
            'pagination' => [
                'current_page' => $vehicles->currentPage(),
                'last_page' => $vehicles->lastPage(),
                'per_page' => $vehicles->perPage(),
                'total' => $vehicles->total(),
            ]
        ]);
    }

    /**
     * Store a newly created vehicle.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'license_plate' => 'required|string|max:255|unique:vehicles,registration_number',
                'type' => 'required|string|in:truck,van,trailer,semi_trailer',
                'brand' => 'nullable|string|max:255',
                'model' => 'nullable|string|max:255',
                'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
                'capacity' => 'nullable|numeric|min:0',
                'status' => 'required|string|in:available,in_use,maintenance,out_of_service',
                'fuel_type' => 'nullable|string|in:diesel,gasoline,electric,hybrid',
                'mileage' => 'nullable|integer|min:0',
                'last_maintenance' => 'nullable|date',
                'next_maintenance' => 'nullable|date',
                'insurance_expiry' => 'nullable|date',
                'notes' => 'nullable|string|max:1000',
                'owner_type' => 'nullable|string|in:company,client,subcontractor',
                'owner_id' => 'nullable|integer',
            ]);

            // Additional validation for owner_id based on owner_type
            if ($request->input('owner_type') === 'client') {
                $request->validate([
                    'owner_id' => 'exists:clients,id',
                ]);
            } elseif ($request->input('owner_type') === 'subcontractor') {
                $request->validate([
                    'owner_id' => 'exists:users,id',
                ]);
            }


            // Map license_plate to both registration_number and license_plate for database storage
            $licenseValue = $validated['license_plate'];
            $validated['registration_number'] = $licenseValue;
            $validated['license_plate'] = $licenseValue;

            $vehicle = Vehicle::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Vehicle created successfully',
                'data' => $vehicle
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified vehicle.
     */
    public function show(Vehicle $vehicle): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $vehicle
        ]);
    }

    /**
     * Update the specified vehicle.
     */
    public function update(Request $request, Vehicle $vehicle): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'license_plate' => 'required|string|max:255|unique:vehicles,registration_number,' . $vehicle->id,
                'type' => 'required|string|in:truck,van,trailer,semi_trailer',
                'brand' => 'nullable|string|max:255',
                'model' => 'nullable|string|max:255',
                'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
                'capacity' => 'nullable|numeric|min:0',
                'status' => 'required|string|in:available,in_use,maintenance,out_of_service',
                'fuel_type' => 'nullable|string|in:diesel,gasoline,electric,hybrid',
                'mileage' => 'nullable|integer|min:0',
                'last_maintenance' => 'nullable|date',
                'next_maintenance' => 'nullable|date',
                'insurance_expiry' => 'nullable|date',
                'notes' => 'nullable|string|max:1000',
            ]);

            // Map license_plate to registration_number for database storage
            $validated['registration_number'] = $validated['license_plate'];
            unset($validated['license_plate']);

            $vehicle->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Vehicle updated successfully',
                'data' => $vehicle->fresh()
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified vehicle.
     */
    public function destroy(Vehicle $vehicle): JsonResponse
    {
        try {
            // Check if vehicle is currently assigned to any active voyages
            $activeVoyages = $vehicle->voyages()->whereNotIn('status', ['complet', 'cancelled'])->count();

            if ($activeVoyages > 0) {
                // Get the active voyages for better error message
                $activeVoyagesList = $vehicle->voyages()
                    ->whereNotIn('status', ['complet', 'cancelled'])
                    ->pluck('reference')
                    ->take(3)
                    ->toArray();
                
                $voyageText = implode(', ', $activeVoyagesList);
                if ($activeVoyages > 3) {
                    $voyageText .= ' and ' . ($activeVoyages - 3) . ' more';
                }

                return response()->json([
                    'success' => false,
                    'message' => "Cannot delete vehicle '{$vehicle->name}' because it has {$activeVoyages} active voyage(s): {$voyageText}. Please complete or cancel these voyages first."
                ], 422);
            }

            // Store vehicle name for success message
            $vehicleName = $vehicle->name;
            $vehicleType = $vehicle->owner_type;

            // Delete the vehicle (foreign key constraints will handle related records)
            $vehicle->delete();

            return response()->json([
                'success' => true,
                'message' => "Vehicle '{$vehicleName}' ({$vehicleType}) has been deleted successfully."
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting vehicle: ' . $e->getMessage(), [
                'vehicle_id' => $vehicle->id,
                'vehicle_name' => $vehicle->name,
                'owner_type' => $vehicle->owner_type,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the vehicle: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available vehicles for assignment.
     */
    public function available(): JsonResponse
    {
        $vehicles = Vehicle::where('status', 'available')
            ->orderBy('name')
            ->get(['id', 'name', 'registration_number', 'type', 'capacity', 'owner_type', 'owner_id']);

        return response()->json([
            'success' => true,
            'data' => $vehicles
        ]);
    }

    /**
     * Get vehicles by client ID.
     */
    public function getByClient($clientId): JsonResponse
    {
        $vehicles = Vehicle::where('owner_type', 'client')
            ->where('owner_id', $clientId)
            ->with('clientOwner:id,name')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $vehicles
        ]);
    }

    /**
     * Get all vehicles with owner information.
     */
    public function getAllWithOwners(): JsonResponse
    {
        $vehicles = Vehicle::with(['clientOwner:id,name', 'userOwner:id,name'])
            ->orderBy('name')
            ->get();

        // Add display_name attribute for each vehicle
        $vehicles->each(function ($vehicle) {
            $ownerInfo = '';
            switch ($vehicle->owner_type) {
                case 'client':
                    $ownerInfo = $vehicle->clientOwner ? " (Client: {$vehicle->clientOwner->name})" : ' (Client)';
                    break;
                case 'subcontractor':
                    $ownerInfo = $vehicle->userOwner ? " (Sous-traitant: {$vehicle->userOwner->name})" : ' (Sous-traitant)';
                    break;
                case 'company':
                    $ownerInfo = ' (Entreprise)';
                    break;
            }
            $vehicle->display_name = $vehicle->name . $ownerInfo;
        });

        return response()->json([
            'success' => true,
            'data' => $vehicles
        ]);
    }

    /**
     * Get vehicle statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total' => Vehicle::count(),
            'available' => Vehicle::where('status', 'available')->count(),
            'in_use' => Vehicle::where('status', 'in_use')->count(),
            'maintenance' => Vehicle::where('status', 'maintenance')->count(),
            'out_of_service' => Vehicle::where('status', 'out_of_service')->count(),
            'by_type' => Vehicle::selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type'),
            'maintenance_due' => Vehicle::where('next_maintenance', '<=', now()->addDays(30))
                ->where('status', '!=', 'out_of_service')
                ->count(),
            'insurance_expiring' => Vehicle::where('insurance_expiry', '<=', now()->addDays(30))
                ->where('status', '!=', 'out_of_service')
                ->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
