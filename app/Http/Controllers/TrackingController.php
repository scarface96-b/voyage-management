<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\VehicleTracking;
use App\Models\DriverLocation;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Voyage;
use App\Helpers\PhpCompatibility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrackingController extends Controller
{
    /**
     * Display the tracking dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            // Admin can see all tracking data
            $vehicles = Vehicle::withGps()
                ->with(['latestTracking', 'subcontractor'])
                ->withRecentLocation(60)
                ->get();
                
            $drivers = User::byRole('driver')
                ->with(['latestLocation'])
                ->whereHas('latestLocation', function ($query) {
                    $query->where('located_at', '>=', now()->subMinutes(60));
                })
                ->get();
        } elseif ($user->isSousTraitant()) {
            // Subcontractor can only see their vehicles and drivers
            $vehicles = $user->vehicles()
                ->withGps()
                ->with(['latestTracking'])
                ->withRecentLocation(60)
                ->get();
                
            $drivers = $user->activeDrivers()
                ->with(['latestLocation'])
                ->whereHas('latestLocation', function ($query) {
                    $query->where('located_at', '>=', now()->subMinutes(60));
                })
                ->get();
        } else {
            // Regular users can only see their own location if they're a driver
            $vehicles = collect();
            $drivers = $user->isDriver() ? collect([$user]) : collect();
        }

        $stats = [
            'total_vehicles' => $vehicles->count(),
            'active_vehicles' => $vehicles->where('status', 'in_use')->count(),
            'total_drivers' => $drivers->count(),
            'active_drivers' => $drivers->where('status', 'driving')->count(),
        ];

        return view('tracking.dashboard', compact('vehicles', 'drivers', 'stats'));
    }

    /**
     * Update vehicle location (API endpoint for GPS devices)
     */
    public function updateVehicleLocation(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'altitude' => ['nullable', 'numeric'],
            'speed' => ['nullable', 'numeric', 'min:0'],
            'heading' => ['nullable', 'numeric', 'between:0,360'],
            'accuracy' => ['nullable', 'numeric', 'min:0'],
            'engine_status' => ['nullable', 'in:on,off,idle'],
            'fuel_level' => ['nullable', 'numeric', 'between:0,100'],
            'odometer' => ['nullable', 'numeric', 'min:0'],
            'sensor_data' => ['nullable', 'array'],
        ]);

        $tracking = VehicleTracking::create([
            'vehicle_id' => $vehicle->id,
            'driver_id' => $request->driver_id,
            'voyage_id' => $request->voyage_id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'altitude' => $request->altitude,
            'speed' => $request->speed ?? 0,
            'heading' => $request->heading,
            'accuracy' => $request->accuracy,
            'engine_status' => $request->engine_status ?? 'off',
            'fuel_level' => $request->fuel_level,
            'odometer' => $request->odometer,
            'sensor_data' => $request->sensor_data,
            'tracked_at' => now(),
            'tracking_source' => 'gps',
            'is_valid' => true,
        ]);

        // Update vehicle's last location timestamp
        $vehicle->update(['last_location_update' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'data' => $tracking
        ]);
    }

    /**
     * Update driver location (API endpoint for mobile apps)
     * Compatible with PHP 7.4+ - uses explicit type casting and safe null handling
     */
    public function updateDriverLocation(Request $request, User $driver)
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'in:available,driving,loading,unloading,break,offline'],
            'duty_status' => ['nullable', 'in:on_duty,off_duty,driving,sleeper_berth'],
            'vehicle_id' => ['nullable', 'exists:vehicles,id'],
            'voyage_id' => ['nullable', 'exists:voyages,id'],
            'metadata' => ['nullable', 'array'],
        ]);

        // Use safe null handling for older PHP versions
        $status = isset($validated['status']) ? $validated['status'] : 'available';
        $dutyStatus = isset($validated['duty_status']) ? $validated['duty_status'] : 'off_duty';
        $vehicleId = isset($validated['vehicle_id']) ? (int) $validated['vehicle_id'] : null;
        $voyageId = isset($validated['voyage_id']) ? (int) $validated['voyage_id'] : null;
        $accuracy = isset($validated['accuracy']) ? (float) $validated['accuracy'] : null;
        $metadata = isset($validated['metadata']) ? $validated['metadata'] : null;

        $location = DriverLocation::create([
            'driver_id' => (int) $driver->id,
            'vehicle_id' => $vehicleId,
            'voyage_id' => $voyageId,
            'latitude' => (float) $validated['latitude'],
            'longitude' => (float) $validated['longitude'],
            'accuracy' => $accuracy,
            'status' => $status,
            'duty_status' => $dutyStatus,
            'located_at' => now(),
            'location_source' => 'mobile',
            'metadata' => $metadata,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'data' => $location,
            'php_version' => PhpCompatibility::getPhpVersion(),
            'compatibility_info' => [
                'php_8_plus' => PhpCompatibility::isPhp8Plus(),
                'union_types_supported' => PhpCompatibility::supportsUnionTypes(),
                'match_supported' => PhpCompatibility::supportsMatchExpression()
            ]
        ]);
    }

    /**
     * Get real-time tracking data for a specific voyage
     */
    public function getVoyageTracking(Voyage $voyage)
    {
        $vehicleTracking = $voyage->vehicleTracking()
            ->with(['vehicle', 'driver'])
            ->recent(60)
            ->orderBy('tracked_at', 'desc')
            ->get();

        $driverLocations = $voyage->driverLocations()
            ->with(['driver', 'vehicle'])
            ->recent(60)
            ->orderBy('located_at', 'desc')
            ->get();

        return response()->json([
            'voyage' => $voyage->load(['vehicle', 'driver', 'sousTraitant']),
            'vehicle_tracking' => $vehicleTracking,
            'driver_locations' => $driverLocations,
            'current_location' => $voyage->getCurrentLocation(),
            'has_active_tracking' => $voyage->hasActiveTracking(),
        ]);
    }

    /**
     * Get tracking history for a vehicle
     */
    public function getVehicleHistory(Vehicle $vehicle, Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $query = $vehicle->trackingRecords()
            ->with(['driver', 'voyage'])
            ->orderBy('tracked_at', 'desc');

        if ($request->start_date) {
            $query->where('tracked_at', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->where('tracked_at', '<=', $request->end_date);
        }

        $limit = $request->limit ?? 100;
        $tracking = $query->limit($limit)->get();

        return response()->json([
            'vehicle' => $vehicle,
            'tracking_history' => $tracking,
            'total_records' => $tracking->count(),
        ]);
    }

    /**
     * Get tracking history for a driver
     */
    public function getDriverHistory(User $driver, Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $query = $driver->driverLocations()
            ->with(['vehicle', 'voyage'])
            ->orderBy('located_at', 'desc');

        if ($request->start_date) {
            $query->where('located_at', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->where('located_at', '<=', $request->end_date);
        }

        $limit = $request->limit ?? 100;
        $locations = $query->limit($limit)->get();

        return response()->json([
            'driver' => $driver,
            'location_history' => $locations,
            'total_records' => $locations->count(),
        ]);
    }

    /**
     * Get live tracking data for dashboard (WebSocket/polling endpoint)
     */
    public function getLiveData(Request $request)
    {
        $user = Auth::user();
        
        // Get recent vehicle tracking
        $vehicleQuery = VehicleTracking::recent(5)
            ->with(['vehicle', 'driver'])
            ->valid();

        // Get recent driver locations
        $driverQuery = DriverLocation::recent(5)
            ->with(['driver', 'vehicle']);

        // Filter based on user permissions
        if ($user->isSousTraitant()) {
            $vehicleIds = $user->vehicles->pluck('id');
            $driverIds = $user->activeDrivers->pluck('id');
            
            $vehicleQuery->whereIn('vehicle_id', $vehicleIds);
            $driverQuery->whereIn('driver_id', $driverIds);
        } elseif ($user->isDriver()) {
            $driverQuery->where('driver_id', $user->id);
            $vehicleQuery->where('driver_id', $user->id);
        }

        $vehicleTracking = $vehicleQuery->orderBy('tracked_at', 'desc')->get();
        $driverLocations = $driverQuery->orderBy('located_at', 'desc')->get();

        return response()->json([
            'timestamp' => now()->toISOString(),
            'vehicle_tracking' => $vehicleTracking,
            'driver_locations' => $driverLocations,
            'stats' => [
                'active_vehicles' => $vehicleTracking->where('engine_status', 'on')->count(),
                'moving_vehicles' => $vehicleTracking->where('speed', '>', 0)->count(),
                'active_drivers' => $driverLocations->whereIn('status', ['driving', 'loading', 'unloading'])->count(),
            ]
        ]);
    }

    /**
     * Generate tracking report
     */
    public function generateReport(Request $request)
    {
        $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'vehicle_ids' => ['nullable', 'array'],
            'vehicle_ids.*' => ['exists:vehicles,id'],
            'driver_ids' => ['nullable', 'array'],
            'driver_ids.*' => ['exists:users,id'],
            'format' => ['nullable', 'in:json,csv,pdf'],
        ]);

        $user = Auth::user();
        $format = $request->format ?? 'json';

        // Build query based on filters and permissions
        $vehicleQuery = VehicleTracking::whereBetween('tracked_at', [
            $request->start_date,
            $request->end_date
        ])->with(['vehicle', 'driver', 'voyage']);

        $driverQuery = DriverLocation::whereBetween('located_at', [
            $request->start_date,
            $request->end_date
        ])->with(['driver', 'vehicle', 'voyage']);

        // Apply filters
        if ($request->vehicle_ids) {
            $vehicleQuery->whereIn('vehicle_id', $request->vehicle_ids);
        }

        if ($request->driver_ids) {
            $driverQuery->whereIn('driver_id', $request->driver_ids);
        }

        // Apply user permissions
        if ($user->isSousTraitant()) {
            $vehicleIds = $user->vehicles->pluck('id');
            $driverIds = $user->activeDrivers->pluck('id');
            
            $vehicleQuery->whereIn('vehicle_id', $vehicleIds);
            $driverQuery->whereIn('driver_id', $driverIds);
        }

        $vehicleData = $vehicleQuery->get();
        $driverData = $driverQuery->get();

        $report = [
            'period' => [
                'start' => $request->start_date,
                'end' => $request->end_date,
            ],
            'summary' => [
                'total_vehicle_records' => $vehicleData->count(),
                'total_driver_records' => $driverData->count(),
                'unique_vehicles' => $vehicleData->pluck('vehicle_id')->unique()->count(),
                'unique_drivers' => $driverData->pluck('driver_id')->unique()->count(),
                'total_distance' => $this->calculateTotalDistance($vehicleData),
                'average_speed' => $vehicleData->avg('speed'),
            ],
            'vehicle_tracking' => $vehicleData,
            'driver_locations' => $driverData,
        ];

        if ($format === 'json') {
            return response()->json($report);
        }

        // TODO: Implement CSV and PDF export
        return response()->json(['message' => 'Format not yet implemented'], 501);
    }

    /**
     * Calculate total distance from tracking data
     */
    private function calculateTotalDistance($trackingData)
    {
        $totalDistance = 0;
        $previousLocation = null;

        foreach ($trackingData->sortBy('tracked_at') as $location) {
            if ($previousLocation) {
                $distance = $this->calculateDistance(
                    $previousLocation->latitude,
                    $previousLocation->longitude,
                    $location->latitude,
                    $location->longitude
                );
                $totalDistance += $distance;
            }
            $previousLocation = $location;
        }

        return round($totalDistance, 2);
    }

    /**
     * Calculate distance between two points using Haversine formula
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
