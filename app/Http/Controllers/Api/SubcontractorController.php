<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubcontractorRequest;
use App\Http\Requests\UpdateSubcontractorRequest;
use App\Http\Resources\SubcontractorResource;
use App\Models\User;
use App\Services\SubcontractorService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SubcontractorController extends Controller
{
    protected SubcontractorService $subcontractorService;

    public function __construct(SubcontractorService $subcontractorService)
    {
        $this->subcontractorService = $subcontractorService;
    }

    /**
     * Display a listing of subcontractors
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->only([
            'search', 'status', 'city', 'has_drivers', 'has_vehicles',
            'sort_by', 'sort_order'
        ]);

        $perPage = $request->get('per_page', 15);
        $perPage = min($perPage, 100); // Limit to 100 items per page

        $subcontractors = $this->subcontractorService->getSubcontractors($filters, $perPage);

        return SubcontractorResource::collection($subcontractors)
            ->additional([
                'meta' => [
                    'filters_applied' => array_filter($filters),
                    'summary' => $this->subcontractorService->getSummaryStats(),
                ]
            ]);
    }

    /**
     * Store a newly created subcontractor
     */
    public function store(StoreSubcontractorRequest $request): JsonResponse
    {
        try {
            $subcontractor = $this->subcontractorService->createSubcontractor($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Sous-traitant créé avec succès.',
                'data' => new SubcontractorResource($subcontractor),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du sous-traitant.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified subcontractor
     */
    public function show(User $subcontractor): JsonResponse
    {
        // Ensure the user is a subcontractor
        if (!$subcontractor->isSousTraitant()) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé ou n\'est pas un sous-traitant.',
            ], 404);
        }

        $subcontractor = $this->subcontractorService->getSubcontractorDetails($subcontractor);
        $statistics = $this->subcontractorService->getSubcontractorStats($subcontractor);

        $subcontractor->statistics = $statistics;

        return response()->json([
            'success' => true,
            'data' => new SubcontractorResource($subcontractor),
        ]);
    }

    /**
     * Update the specified subcontractor
     */
    public function update(UpdateSubcontractorRequest $request, User $subcontractor): JsonResponse
    {
        // Ensure the user is a subcontractor
        if (!$subcontractor->isSousTraitant()) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé ou n\'est pas un sous-traitant.',
            ], 404);
        }

        try {
            $updatedSubcontractor = $this->subcontractorService->updateSubcontractor(
                $subcontractor,
                $request->validated()
            );

            return response()->json([
                'success' => true,
                'message' => 'Sous-traitant mis à jour avec succès.',
                'data' => new SubcontractorResource($updatedSubcontractor),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du sous-traitant.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified subcontractor
     */
    public function destroy(User $subcontractor): JsonResponse
    {
        // Ensure the user is a subcontractor
        if (!$subcontractor->isSousTraitant()) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé ou n\'est pas un sous-traitant.',
            ], 404);
        }

        try {
            $this->subcontractorService->deleteSubcontractor($subcontractor);

            return response()->json([
                'success' => true,
                'message' => 'Sous-traitant supprimé avec succès.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Assign drivers to a subcontractor
     */
    public function assignDrivers(Request $request, User $subcontractor): JsonResponse
    {
        $request->validate([
            'driver_ids' => ['required', 'array', 'min:1'],
            'driver_ids.*' => ['exists:users,id'],
        ]);

        if (!$subcontractor->isSousTraitant()) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé ou n\'est pas un sous-traitant.',
            ], 404);
        }

        try {
            $results = $this->subcontractorService->assignDrivers(
                $subcontractor,
                $request->driver_ids
            );

            $successCount = collect($results)->where('success', true)->count();
            $totalCount = count($results);

            return response()->json([
                'success' => $successCount > 0,
                'message' => "{$successCount}/{$totalCount} chauffeur(s) assigné(s) avec succès.",
                'results' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'assignation des chauffeurs.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove drivers from a subcontractor
     */
    public function removeDrivers(Request $request, User $subcontractor): JsonResponse
    {
        $request->validate([
            'driver_ids' => ['required', 'array', 'min:1'],
            'driver_ids.*' => ['exists:users,id'],
        ]);

        if (!$subcontractor->isSousTraitant()) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé ou n\'est pas un sous-traitant.',
            ], 404);
        }

        try {
            $results = $this->subcontractorService->removeDrivers(
                $subcontractor,
                $request->driver_ids
            );

            $successCount = collect($results)->where('success', true)->count();
            $totalCount = count($results);

            return response()->json([
                'success' => $successCount > 0,
                'message' => "{$successCount}/{$totalCount} chauffeur(s) retiré(s) avec succès.",
                'results' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du retrait des chauffeurs.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Assign vehicles to a subcontractor
     */
    public function assignVehicles(Request $request, User $subcontractor): JsonResponse
    {
        $request->validate([
            'vehicle_ids' => ['required', 'array', 'min:1'],
            'vehicle_ids.*' => ['exists:vehicles,id'],
        ]);

        if (!$subcontractor->isSousTraitant()) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé ou n\'est pas un sous-traitant.',
            ], 404);
        }

        try {
            $results = $this->subcontractorService->assignVehicles(
                $subcontractor,
                $request->vehicle_ids
            );

            $successCount = collect($results)->where('success', true)->count();
            $totalCount = count($results);

            return response()->json([
                'success' => $successCount > 0,
                'message' => "{$successCount}/{$totalCount} véhicule(s) assigné(s) avec succès.",
                'results' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'assignation des véhicules.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove vehicles from a subcontractor
     */
    public function removeVehicles(Request $request, User $subcontractor): JsonResponse
    {
        $request->validate([
            'vehicle_ids' => ['required', 'array', 'min:1'],
            'vehicle_ids.*' => ['exists:vehicles,id'],
        ]);

        if (!$subcontractor->isSousTraitant()) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé ou n\'est pas un sous-traitant.',
            ], 404);
        }

        try {
            $results = $this->subcontractorService->removeVehicles(
                $subcontractor,
                $request->vehicle_ids
            );

            $successCount = collect($results)->where('success', true)->count();
            $totalCount = count($results);

            return response()->json([
                'success' => $successCount > 0,
                'message' => "{$successCount}/{$totalCount} véhicule(s) retiré(s) avec succès.",
                'results' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du retrait des véhicules.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get available drivers for assignment
     */
    public function availableDrivers(): JsonResponse
    {
        $drivers = $this->subcontractorService->getAvailableDrivers();

        return response()->json([
            'success' => true,
            'data' => $drivers,
            'count' => $drivers->count(),
        ]);
    }

    /**
     * Get available vehicles for assignment
     */
    public function availableVehicles(): JsonResponse
    {
        $vehicles = $this->subcontractorService->getAvailableVehicles();

        return response()->json([
            'success' => true,
            'data' => $vehicles,
            'count' => $vehicles->count(),
        ]);
    }

    /**
     * Bulk update subcontractor status
     */
    public function bulkUpdateStatus(Request $request): JsonResponse
    {
        $request->validate([
            'subcontractor_ids' => ['required', 'array', 'min:1'],
            'subcontractor_ids.*' => ['exists:users,id'],
            'status' => ['required', 'in:available,busy,on_leave,inactive'],
        ]);

        try {
            $result = $this->subcontractorService->bulkUpdateStatus(
                $request->subcontractor_ids,
                $request->status
            );

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour en lot.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get subcontractor statistics
     */
    public function statistics(User $subcontractor): JsonResponse
    {
        if (!$subcontractor->isSousTraitant()) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé ou n\'est pas un sous-traitant.',
            ], 404);
        }

        $statistics = $this->subcontractorService->getSubcontractorStats($subcontractor);

        return response()->json([
            'success' => true,
            'data' => $statistics,
        ]);
    }

    /**
     * Get summary statistics for all subcontractors
     */
    public function summaryStatistics(): JsonResponse
    {
        $statistics = $this->subcontractorService->getSummaryStats();

        return response()->json([
            'success' => true,
            'data' => $statistics,
        ]);
    }
}
