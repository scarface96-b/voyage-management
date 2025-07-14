<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use App\Models\Voyage;

class DashboardController extends Controller
{
    public function index()
    {
        $statistics = [
            'total_roles' => Role::count(),
            'total_users' => User::count(),
            'total_voyages' => Voyage::count(),
            'active_voyages' => Voyage::whereNotIn('status', ['complet'])->count(),
            'pending_validations' => Voyage::where('status', 'reception_cmr')->count(),
            'completed_voyages' => Voyage::where('status', 'complet')->count(),
            'admin_users' => User::whereHas('role', fn($q) => $q->where('name', 'admin'))->count(),
            'driver_users' => User::whereHas('role', fn($q) => $q->where('name', 'driver'))->count(),
        ];

        $apiEndpoints = [
            'login' => route('api.auth.login'),
            'logout' => route('api.auth.logout'),
            'user' => route('api.user'),
            'voyages' => route('api.voyages.index'),
            'dashboard' => route('api.dashboard'),
        ];

        $defaultCredentials = [
            'admin' => [
                'email' => 'admin@example.com',
                'password' => 'password',
            ],
            'driver' => [
                'email' => 'driver@example.com',
                'password' => 'password',
            ],
        ];

        return response()->json([
            'message' => 'Dashboard statistics retrieved successfully',
            'statistics' => $statistics,
            'api_endpoints' => $apiEndpoints,
            'default_credentials' => $defaultCredentials,
        ]);
    }
}
