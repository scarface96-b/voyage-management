<?php

use App\Http\Controllers\VoyageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Route de test temporaire pour démonstration (à supprimer en production)
Route::get('/demo', function () {
    return view('spa');
})->name('demo');

// Add login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/voyages/test', [\App\Http\Controllers\VoyageController::class, 'store']);

Route::middleware(['auth'])->group(function () {
    // Dashboard - SPA Vue.js Application
    Route::get('/dashboard', function () {
        return view('spa');
    })->name('dashboard');
    // Route::post('/voyages/store', [VoyageController::class, 'store'])->name('voyages.store'); // Removed duplicate
    // Voyages
    Route::resource('voyages', VoyageController::class);
    Route::post('/voyages/{voyage}/assign', [VoyageController::class, 'assignSousTraitant'])->name('voyages.assign');
    Route::post('/voyages/{voyage}/validate-attribution', [VoyageController::class, 'validateAttribution'])->name('voyages.validate-attribution');
    Route::post('/voyages/{voyage}/validate-decrochage', [VoyageController::class, 'validateDecrochage'])->name('voyages.validate-decrochage');
    Route::post('/voyages/{voyage}/validate-cmr/{type}', [VoyageController::class, 'validateCmrReception'])->name('voyages.validate-cmr');
    
    // CMR Upload routes for drivers
    Route::get('/voyages/{voyage}/cmr', [\App\Http\Controllers\VoyageCmrController::class, 'show'])->name('voyages.cmr.show');
    Route::post('/voyages/{voyage}/cmr', [\App\Http\Controllers\VoyageCmrController::class, 'storeCmr'])->name('voyages.cmr.store');
    Route::get('/voyages/{voyage}/cmr/{attachment}/download', [\App\Http\Controllers\VoyageCmrController::class, 'download'])->name('voyages.cmr.download');
    Route::delete('/voyages/{voyage}/cmr/{attachment}', [\App\Http\Controllers\VoyageCmrController::class, 'delete'])->name('voyages.cmr.delete');
    
    // User Management (Admin only)
    Route::resource('users', UserController::class);
    Route::post('/voyages/store', [VoyageController::class, 'store'])->name('voyages.store');
    // CRM Module (Admin only)
    Route::prefix('crm')->name('crm.')->middleware('admin')->group(function () {
        Route::get('/clients', [\App\Http\Controllers\CRMController::class, 'index'])->name('clients.index');
        Route::get('/clients/create', [\App\Http\Controllers\CRMController::class, 'createClient'])->name('clients.create');
        Route::post('/clients', [\App\Http\Controllers\CRMController::class, 'storeClient'])->name('clients.store');
        Route::get('/clients/{client}', [\App\Http\Controllers\CRMController::class, 'showClient'])->name('clients.show');
        Route::get('/clients/{client}/edit', [\App\Http\Controllers\CRMController::class, 'editClient'])->name('clients.edit');
        Route::put('/clients/{client}', [\App\Http\Controllers\CRMController::class, 'updateClient'])->name('clients.update');
        Route::delete('/clients/{client}', [\App\Http\Controllers\CRMController::class, 'destroyClient'])->name('clients.destroy');

        // Interactions
        Route::get('/clients/{client}/interactions/create', [\App\Http\Controllers\CRMController::class, 'createInteraction'])->name('interactions.create');
        Route::post('/clients/{client}/interactions', [\App\Http\Controllers\CRMController::class, 'storeInteraction'])->name('interactions.store');
        Route::get('/clients/{client}/interactions/{interaction}/edit', [\App\Http\Controllers\CRMController::class, 'editInteraction'])->name('interactions.edit');
        Route::put('/clients/{client}/interactions/{interaction}', [\App\Http\Controllers\CRMController::class, 'updateInteraction'])->name('interactions.update');
        Route::delete('/clients/{client}/interactions/{interaction}', [\App\Http\Controllers\CRMController::class, 'destroyInteraction'])->name('interactions.destroy');
    });
    
    // Driver-specific routes
    Route::get('/my-voyages', [VoyageController::class, 'index'])->name('my-voyages');
    
    // Profile
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    // Vehicles resource route
    Route::resource('vehicles', \App\Http\Controllers\VehicleController::class);

    // Subcontractor Management (Admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('subcontractors', \App\Http\Controllers\SubcontractorController::class);
        Route::post('/subcontractors/{subcontractor}/assign-driver', [\App\Http\Controllers\SubcontractorController::class, 'assignDriver'])->name('subcontractors.assign-driver');
        Route::delete('/subcontractors/{subcontractor}/remove-driver/{driver}', [\App\Http\Controllers\SubcontractorController::class, 'removeDriver'])->name('subcontractors.remove-driver');
        Route::post('/subcontractors/{subcontractor}/assign-vehicle', [\App\Http\Controllers\SubcontractorController::class, 'assignVehicle'])->name('subcontractors.assign-vehicle');
        Route::delete('/subcontractors/{subcontractor}/remove-vehicle/{vehicle}', [\App\Http\Controllers\SubcontractorController::class, 'removeVehicle'])->name('subcontractors.remove-vehicle');
        Route::get('/api/available-drivers', [\App\Http\Controllers\SubcontractorController::class, 'getAvailableDrivers'])->name('api.available-drivers');
        Route::get('/api/available-vehicles', [\App\Http\Controllers\SubcontractorController::class, 'getAvailableVehicles'])->name('api.available-vehicles');
    });

    // Tracking Dashboard (accessible to admin and subcontractors)
    Route::middleware(['auth'])->group(function () {
        Route::get('/tracking', [\App\Http\Controllers\TrackingController::class, 'dashboard'])->name('tracking.dashboard');
        Route::get('/tracking/live-data', [\App\Http\Controllers\TrackingController::class, 'getLiveData'])->name('tracking.live-data');
        Route::get('/tracking/voyage/{voyage}', [\App\Http\Controllers\TrackingController::class, 'getVoyageTracking'])->name('tracking.voyage');
        Route::get('/tracking/vehicle/{vehicle}/history', [\App\Http\Controllers\TrackingController::class, 'getVehicleHistory'])->name('tracking.vehicle.history');
        Route::get('/tracking/driver/{driver}/history', [\App\Http\Controllers\TrackingController::class, 'getDriverHistory'])->name('tracking.driver.history');
        Route::post('/tracking/report', [\App\Http\Controllers\TrackingController::class, 'generateReport'])->name('tracking.report');
    });
});

require __DIR__.'/auth.php';
