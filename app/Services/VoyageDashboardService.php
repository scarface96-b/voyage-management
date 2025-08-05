<?php

namespace App\Services;

use App\Models\Voyage;
use App\Models\User;
use App\Models\Client;
use App\Models\Vehicle;

class VoyageDashboardService
{
    /**
     * Get dashboard data for admin users
     *
     * @return array
     */
    public function getAdminDashboardData(): array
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
            'totalVehicles' => Vehicle::count(),
            'clientVehicles' => Vehicle::where('owner_type', 'client')
                                      ->with('clientOwner')
                                      ->latest('created_at')
                                      ->take(5)
                                      ->get(),
            'totalClientVehicles' => Vehicle::where('owner_type', 'client')->count(),
            'availableClientVehicles' => Vehicle::where('owner_type', 'client')
                                               ->where('status', 'available')
                                               ->count(),
            'vehiclesByType' => Vehicle::where('owner_type', 'client')
                                      ->selectRaw('type, COUNT(*) as count')
                                      ->groupBy('type')
                                      ->get(),
        ];
    }

    /**
     * Get dashboard data for subcontractor users
     *
     * @param int|null $userId
     * @return array
     */
    public function getSubcontractorDashboardData(?int $userId): array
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
}
