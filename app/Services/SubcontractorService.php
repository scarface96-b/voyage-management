<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use App\Models\Vehicle;
use App\Models\SubcontractorDriver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class SubcontractorService
{
    /**
     * Get paginated list of subcontractors with filters
     */
    public function getSubcontractors(array $filters = [], int $perPage = 15)
    {
        $query = User::byRole('sous_traitant')
            ->with(['activeDrivers', 'vehicles'])
            ->withCount(['activeDrivers', 'vehicles', 'voyagesSousTraitant']);

        // Apply filters
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['city'])) {
            $query->where('city', 'like', "%{$filters['city']}%");
        }

        if (!empty($filters['has_drivers'])) {
            if ($filters['has_drivers'] === 'yes') {
                $query->has('activeDrivers');
            } else {
                $query->doesntHave('activeDrivers');
            }
        }

        if (!empty($filters['has_vehicles'])) {
            if ($filters['has_vehicles'] === 'yes') {
                $query->has('vehicles');
            } else {
                $query->doesntHave('vehicles');
            }
        }

        // Sorting
        $sortBy = $filters['sort_by'] ?? 'name';
        $sortOrder = $filters['sort_order'] ?? 'asc';
        
        $allowedSorts = ['name', 'email', 'created_at', 'status', 'city'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        return $query->paginate($perPage);
    }

    /**
     * Create a new subcontractor
     */
    public function createSubcontractor(array $data): User
    {
        $sousTraitantRole = Role::where('name', 'sous_traitant')->firstOrFail();

        return DB::transaction(function () use ($data, $sousTraitantRole) {
            $subcontractor = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role_id' => $sousTraitantRole->id,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'postal_code' => $data['postal_code'] ?? null,
                'status' => $data['status'] ?? 'available',
                'license_number' => $data['license_number'] ?? null,
                'license_type' => $data['license_type'] ?? null,
                'experience_years' => $data['experience_years'] ?? null,
                'hourly_rate' => $data['hourly_rate'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            // Assign initial drivers if provided
            if (!empty($data['driver_ids'])) {
                $this->assignDrivers($subcontractor, $data['driver_ids']);
            }

            // Assign initial vehicles if provided
            if (!empty($data['vehicle_ids'])) {
                $this->assignVehicles($subcontractor, $data['vehicle_ids']);
            }

            return $subcontractor->load(['activeDrivers', 'vehicles']);
        });
    }

    /**
     * Update a subcontractor
     */
    public function updateSubcontractor(User $subcontractor, array $data): User
    {
        return DB::transaction(function () use ($subcontractor, $data) {
            $updateData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'postal_code' => $data['postal_code'] ?? null,
                'status' => $data['status'] ?? $subcontractor->status,
                'license_number' => $data['license_number'] ?? null,
                'license_type' => $data['license_type'] ?? null,
                'experience_years' => $data['experience_years'] ?? null,
                'hourly_rate' => $data['hourly_rate'] ?? null,
                'notes' => $data['notes'] ?? null,
            ];

            if (!empty($data['password'])) {
                $updateData['password'] = Hash::make($data['password']);
            }

            $subcontractor->update($updateData);

            return $subcontractor->load(['activeDrivers', 'vehicles']);
        });
    }

    /**
     * Delete a subcontractor
     */
    public function deleteSubcontractor(User $subcontractor): bool
    {
        // Check if subcontractor has active voyages
        $activeVoyages = $subcontractor->voyagesSousTraitant()
            ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage'])
            ->count();

        if ($activeVoyages > 0) {
            throw new \Exception('Ce sous-traitant a des voyages actifs et ne peut pas être supprimé.');
        }

        return DB::transaction(function () use ($subcontractor) {
            // Deactivate driver assignments
            SubcontractorDriver::where('subcontractor_id', $subcontractor->id)
                ->where('status', 'active')
                ->update(['status' => 'inactive', 'end_date' => now()]);

            // Remove vehicle assignments
            Vehicle::where('subcontractor_id', $subcontractor->id)
                ->update(['subcontractor_id' => null]);

            return $subcontractor->delete();
        });
    }

    /**
     * Get subcontractor with detailed information
     */
    public function getSubcontractorDetails(User $subcontractor): User
    {
        return $subcontractor->load([
            'activeDrivers.role',
            'vehicles.latestTracking',
            'voyagesSousTraitant' => function ($query) {
                $query->with(['client', 'vehicle'])
                      ->latest()
                      ->limit(10);
            }
        ]);
    }

    /**
     * Assign drivers to a subcontractor
     */
    public function assignDrivers(User $subcontractor, array $driverIds): array
    {
        $results = [];
        
        foreach ($driverIds as $driverId) {
            // Check if driver is already assigned to another subcontractor
            $existingAssignment = SubcontractorDriver::where('driver_id', $driverId)
                ->where('status', 'active')
                ->first();

            if ($existingAssignment) {
                $results[] = [
                    'driver_id' => $driverId,
                    'success' => false,
                    'message' => 'Chauffeur déjà assigné à un autre sous-traitant'
                ];
                continue;
            }

            SubcontractorDriver::create([
                'subcontractor_id' => $subcontractor->id,
                'driver_id' => $driverId,
                'status' => 'active',
                'assigned_date' => now(),
            ]);

            $results[] = [
                'driver_id' => $driverId,
                'success' => true,
                'message' => 'Chauffeur assigné avec succès'
            ];
        }

        return $results;
    }

    /**
     * Remove drivers from a subcontractor
     */
    public function removeDrivers(User $subcontractor, array $driverIds): array
    {
        $results = [];

        foreach ($driverIds as $driverId) {
            $assignment = SubcontractorDriver::where('subcontractor_id', $subcontractor->id)
                ->where('driver_id', $driverId)
                ->where('status', 'active')
                ->first();

            if ($assignment) {
                $assignment->update([
                    'status' => 'inactive',
                    'end_date' => now(),
                ]);

                $results[] = [
                    'driver_id' => $driverId,
                    'success' => true,
                    'message' => 'Chauffeur retiré avec succès'
                ];
            } else {
                $results[] = [
                    'driver_id' => $driverId,
                    'success' => false,
                    'message' => 'Assignment non trouvé'
                ];
            }
        }

        return $results;
    }

    /**
     * Assign vehicles to a subcontractor
     */
    public function assignVehicles(User $subcontractor, array $vehicleIds): array
    {
        $results = [];

        foreach ($vehicleIds as $vehicleId) {
            $vehicle = Vehicle::find($vehicleId);

            if (!$vehicle) {
                $results[] = [
                    'vehicle_id' => $vehicleId,
                    'success' => false,
                    'message' => 'Véhicule non trouvé'
                ];
                continue;
            }

            if ($vehicle->subcontractor_id) {
                $results[] = [
                    'vehicle_id' => $vehicleId,
                    'success' => false,
                    'message' => 'Véhicule déjà assigné à un autre sous-traitant'
                ];
                continue;
            }

            $vehicle->update(['subcontractor_id' => $subcontractor->id]);

            $results[] = [
                'vehicle_id' => $vehicleId,
                'success' => true,
                'message' => 'Véhicule assigné avec succès'
            ];
        }

        return $results;
    }

    /**
     * Remove vehicles from a subcontractor
     */
    public function removeVehicles(User $subcontractor, array $vehicleIds): array
    {
        $results = [];

        foreach ($vehicleIds as $vehicleId) {
            $vehicle = Vehicle::find($vehicleId);

            if (!$vehicle || $vehicle->subcontractor_id !== $subcontractor->id) {
                $results[] = [
                    'vehicle_id' => $vehicleId,
                    'success' => false,
                    'message' => 'Véhicule non trouvé ou n\'appartient pas à ce sous-traitant'
                ];
                continue;
            }

            $vehicle->update(['subcontractor_id' => null]);

            $results[] = [
                'vehicle_id' => $vehicleId,
                'success' => true,
                'message' => 'Véhicule retiré avec succès'
            ];
        }

        return $results;
    }

    /**
     * Get available drivers for assignment
     */
    public function getAvailableDrivers()
    {
        return User::byRole('driver')
            ->whereDoesntHave('driverAssignments', function ($query) {
                $query->where('status', 'active');
            })
            ->select('id', 'name', 'email', 'phone', 'status')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get available vehicles for assignment
     */
    public function getAvailableVehicles()
    {
        return Vehicle::whereNull('subcontractor_id')
            ->where('status', 'available')
            ->select('id', 'name', 'registration_number', 'type', 'brand', 'model', 'status')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get subcontractor statistics
     */
    public function getSubcontractorStats(User $subcontractor): array
    {
        return [
            'total_drivers' => $subcontractor->activeDrivers()->count(),
            'total_vehicles' => $subcontractor->vehicles()->count(),
            'active_voyages' => $subcontractor->voyagesSousTraitant()
                ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage'])
                ->count(),
            'completed_voyages' => $subcontractor->voyagesSousTraitant()
                ->where('status', 'complet')
                ->count(),
            'total_voyages' => $subcontractor->voyagesSousTraitant()->count(),
            'monthly_voyages' => $subcontractor->voyagesSousTraitant()
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }

    /**
     * Bulk update subcontractor status
     */
    public function bulkUpdateStatus(array $subcontractorIds, string $status): array
    {
        $validStatuses = ['available', 'busy', 'on_leave', 'inactive'];
        
        if (!in_array($status, $validStatuses)) {
            throw new \InvalidArgumentException('Statut invalide');
        }

        $updated = User::byRole('sous_traitant')
            ->whereIn('id', $subcontractorIds)
            ->update(['status' => $status]);

        return [
            'updated_count' => $updated,
            'status' => $status,
            'message' => "{$updated} sous-traitant(s) mis à jour avec le statut '{$status}'"
        ];
    }

    /**
     * Get subcontractors summary statistics
     */
    public function getSummaryStats(): array
    {
        $subcontractors = User::byRole('sous_traitant');

        return [
            'total_subcontractors' => $subcontractors->count(),
            'active_subcontractors' => $subcontractors->where('status', 'available')->count(),
            'busy_subcontractors' => $subcontractors->where('status', 'busy')->count(),
            'inactive_subcontractors' => $subcontractors->where('status', 'inactive')->count(),
            'total_assigned_drivers' => SubcontractorDriver::where('status', 'active')->count(),
            'total_assigned_vehicles' => Vehicle::whereNotNull('subcontractor_id')->count(),
        ];
    }
}
