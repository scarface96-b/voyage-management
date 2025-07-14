<?php

use App\Http\Controllers\Api\VoyageController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\ClientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication routes
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});
Route::middleware('auth:sanctum')->get('user', [AuthController::class, 'user']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Voyage management routes
    Route::prefix('voyages')->group(function () {
        Route::get('/', [VoyageController::class, 'index']);
        Route::post('/', [VoyageController::class, 'store']);
        Route::get('/statistics', [VoyageController::class, 'statistics']);
        Route::get('/{voyage}', [VoyageController::class, 'show']);
        
        // Workflow routes
        Route::post('/{voyage}/assign', [VoyageController::class, 'assign']);
        Route::patch('/{voyage}/validate-attribution', [VoyageController::class, 'validateAttribution']);
        Route::patch('/{voyage}/validate-decrochage', [VoyageController::class, 'validateDecrochage']);
        Route::patch('/{voyage}/validate-cmr', [VoyageController::class, 'validateCmr']);
    });

    // Dashboard route
    Route::get('/dashboard', [\App\Http\Controllers\Api\DashboardController::class, 'index']);

    // Vehicle management routes
    Route::prefix('vehicles')->group(function () {
        Route::get('/', [VehicleController::class, 'index']);
        Route::post('/', [VehicleController::class, 'store']);
        Route::get('/statistics', [VehicleController::class, 'statistics']);
        Route::get('/available', [VehicleController::class, 'available']);
        Route::get('/all-with-owners', [VehicleController::class, 'getAllWithOwners']);
        Route::get('/client/{clientId}', [VehicleController::class, 'getByClient']);
        Route::get('/{vehicle}', [VehicleController::class, 'show']);
        Route::put('/{vehicle}', [VehicleController::class, 'update']);
        Route::delete('/{vehicle}', [VehicleController::class, 'destroy']);
    });

    // Client management routes
    Route::prefix('clients')->group(function () {
        Route::get('/', [ClientController::class, 'index']);
        Route::post('/', [ClientController::class, 'store']);
        Route::get('/statistics', [ClientController::class, 'statistics']);
        Route::get('/active', [ClientController::class, 'active']);
        Route::get('/{client}', [ClientController::class, 'show']);
        Route::put('/{client}', [ClientController::class, 'update']);
        Route::delete('/{client}', [ClientController::class, 'destroy']);
        Route::post('/{client}/interactions', [ClientController::class, 'addInteraction']);
    });

    // User management routes (admin only)
    Route::middleware('admin')->prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{user}', [UserController::class, 'show']);
        Route::put('/{user}', [UserController::class, 'update']);
        Route::delete('/{user}', [UserController::class, 'destroy']);
        Route::get('/drivers/available', [UserController::class, 'availableDrivers']);
        Route::get('/drivers', [UserController::class, 'drivers']);
        Route::post('/drivers', [UserController::class, 'storeDriver']);
    });

    // Subcontractor management routes (admin only)
    Route::middleware('admin')->prefix('subcontractors')->group(function () {
        Route::get('/', [\App\Http\Controllers\SubcontractorController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\SubcontractorController::class, 'store']);
        Route::get('/{subcontractor}', [\App\Http\Controllers\SubcontractorController::class, 'show']);
        Route::put('/{subcontractor}', [\App\Http\Controllers\SubcontractorController::class, 'update']);
        Route::delete('/{subcontractor}', [\App\Http\Controllers\SubcontractorController::class, 'destroy']);
        Route::post('/{subcontractor}/assign-driver', [\App\Http\Controllers\SubcontractorController::class, 'assignDriver']);
        Route::delete('/{subcontractor}/remove-driver/{driver}', [\App\Http\Controllers\SubcontractorController::class, 'removeDriver']);
        Route::post('/{subcontractor}/assign-vehicle', [\App\Http\Controllers\SubcontractorController::class, 'assignVehicle']);
        Route::delete('/{subcontractor}/remove-vehicle/{vehicle}', [\App\Http\Controllers\SubcontractorController::class, 'removeVehicle']);
        Route::get('/available-drivers', [\App\Http\Controllers\SubcontractorController::class, 'getAvailableDrivers']);
        Route::get('/available-vehicles', [\App\Http\Controllers\SubcontractorController::class, 'getAvailableVehicles']);
    });

    // Real-time tracking API routes
    Route::prefix('tracking')->group(function () {
        // Vehicle tracking endpoints
        Route::post('/vehicles/{vehicle}/location', [\App\Http\Controllers\TrackingController::class, 'updateVehicleLocation']);
        Route::get('/vehicles/{vehicle}/history', [\App\Http\Controllers\TrackingController::class, 'getVehicleHistory']);
        
        // Driver tracking endpoints
        Route::post('/drivers/{driver}/location', [\App\Http\Controllers\TrackingController::class, 'updateDriverLocation']);
        Route::get('/drivers/{driver}/history', [\App\Http\Controllers\TrackingController::class, 'getDriverHistory']);
        
        // Voyage tracking
        Route::get('/voyages/{voyage}', [\App\Http\Controllers\TrackingController::class, 'getVoyageTracking']);
        
        // Live data for dashboard
        Route::get('/live-data', [\App\Http\Controllers\TrackingController::class, 'getLiveData']);
        
        // Reports
        Route::post('/reports', [\App\Http\Controllers\TrackingController::class, 'generateReport']);
    });
});

// Health check route
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'version' => config('app.version', '1.0.0')
    ]);
});

// Temporary unprotected routes for testing
Route::prefix('test')->group(function () {
    Route::post('/vehicles', [VehicleController::class, 'store']);
    Route::get('/vehicles', [VehicleController::class, 'index']);
    Route::get('/vehicles/all-with-owners', [VehicleController::class, 'getAllWithOwners']);
    Route::get('/vehicles/client/{clientId}', [VehicleController::class, 'getByClient']);
    Route::post('/clients', [ClientController::class, 'store']);
    Route::get('/clients', [ClientController::class, 'index']);
    Route::delete('/clients/{client}', [ClientController::class, 'destroy']);
    Route::get('/drivers', [UserController::class, 'drivers']);
    Route::post('/drivers', [UserController::class, 'storeDriver']);
    Route::delete('/drivers/{user}', [UserController::class, 'destroy']);
    Route::post('/voyages', [VoyageController::class, 'store']);
    Route::get('/voyages', [VoyageController::class, 'index']);
    
    // Add endpoint to get users as clients
    Route::get('/users', function () {
        $users = \App\Models\User::select('id', 'name', 'email', 'role_id')->get();
        return response()->json(['data' => $users]);
    });
});
