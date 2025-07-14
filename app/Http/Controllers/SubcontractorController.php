<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Vehicle;
use App\Models\SubcontractorDriver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class SubcontractorController extends Controller
{
    // Middleware will be applied in routes

    /**
     * Display a listing of subcontractors
     */
    public function index()
    {
        $subcontractors = User::byRole('sous_traitant')
            ->with(['activeDrivers', 'vehicles'])
            ->withCount(['activeDrivers', 'vehicles', 'voyagesSousTraitant'])
            ->paginate(10);

        return view('subcontractors.index', compact('subcontractors'));
    }

    /**
     * Show the form for creating a new subcontractor
     */
    public function create()
    {
        return view('subcontractors.create');
    }

    /**
     * Store a newly created subcontractor
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
        ]);

        $sousTraitantRole = Role::where('name', 'sous_traitant')->first();

        $subcontractor = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $sousTraitantRole->id,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'status' => 'available',
        ]);

        return redirect()
            ->route('subcontractors.index')
            ->with('success', 'Sous-traitant créé avec succès.');
    }

    /**
     * Display the specified subcontractor
     */
    public function show(User $subcontractor)
    {
        $subcontractor->load([
            'activeDrivers',
            'vehicles.latestTracking',
            'voyagesSousTraitant' => function ($query) {
                $query->latest()->limit(10);
            }
        ]);

        $stats = [
            'total_drivers' => $subcontractor->activeDrivers->count(),
            'total_vehicles' => $subcontractor->vehicles->count(),
            'active_voyages' => $subcontractor->voyagesSousTraitant()
                ->whereIn('status', ['attribue', 'recu_attribution', 'decrochage'])
                ->count(),
            'completed_voyages' => $subcontractor->voyagesSousTraitant()
                ->where('status', 'complet')
                ->count(),
        ];

        return view('subcontractors.show', compact('subcontractor', 'stats'));
    }

    /**
     * Show the form for editing the specified subcontractor
     */
    public function edit(User $subcontractor)
    {
        return view('subcontractors.edit', compact('subcontractor'));
    }

    /**
     * Update the specified subcontractor
     */
    public function update(Request $request, User $subcontractor)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $subcontractor->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'status' => ['required', 'in:available,busy,on_leave,inactive'],
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['required', 'confirmed', Rules\Password::defaults()]
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $subcontractor->update($data);

        return redirect()
            ->route('subcontractors.index')
            ->with('success', 'Sous-traitant mis à jour avec succès.');
    }

    /**
     * Remove the specified subcontractor
     */
    public function destroy(User $subcontractor)
    {
        // Check if subcontractor has active voyages
        if ($subcontractor->voyagesSousTraitant()->whereIn('status', ['attribue', 'recu_attribution', 'decrochage'])->exists()) {
            return redirect()
                ->route('subcontractors.index')
                ->with('error', 'Ce sous-traitant a des voyages actifs et ne peut pas être supprimé.');
        }

        // Deactivate driver assignments
        SubcontractorDriver::where('subcontractor_id', $subcontractor->id)
            ->where('status', 'active')
            ->update(['status' => 'inactive', 'end_date' => now()]);

        // Remove vehicle assignments
        Vehicle::where('subcontractor_id', $subcontractor->id)
            ->update(['subcontractor_id' => null]);

        $subcontractor->delete();

        return redirect()
            ->route('subcontractors.index')
            ->with('success', 'Sous-traitant supprimé avec succès.');
    }

    /**
     * Assign a driver to a subcontractor
     */
    public function assignDriver(Request $request, User $subcontractor)
    {
        $request->validate([
            'driver_id' => ['required', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
        ]);

        // Check if driver is already assigned to another subcontractor
        $existingAssignment = SubcontractorDriver::where('driver_id', $request->driver_id)
            ->where('status', 'active')
            ->first();

        if ($existingAssignment) {
            return back()->with('error', 'Ce chauffeur est déjà assigné à un autre sous-traitant.');
        }

        SubcontractorDriver::create([
            'subcontractor_id' => $subcontractor->id,
            'driver_id' => $request->driver_id,
            'status' => 'active',
            'assigned_date' => now(),
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Chauffeur assigné avec succès.');
    }

    /**
     * Remove a driver from a subcontractor
     */
    public function removeDriver(User $subcontractor, User $driver)
    {
        $assignment = SubcontractorDriver::where('subcontractor_id', $subcontractor->id)
            ->where('driver_id', $driver->id)
            ->where('status', 'active')
            ->first();

        if ($assignment) {
            $assignment->update([
                'status' => 'inactive',
                'end_date' => now(),
            ]);

            return back()->with('success', 'Chauffeur retiré avec succès.');
        }

        return back()->with('error', 'Assignment non trouvé.');
    }

    /**
     * Assign a vehicle to a subcontractor
     */
    public function assignVehicle(Request $request, User $subcontractor)
    {
        $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);

        if ($vehicle->subcontractor_id) {
            return back()->with('error', 'Ce véhicule est déjà assigné à un autre sous-traitant.');
        }

        $vehicle->update(['subcontractor_id' => $subcontractor->id]);

        return back()->with('success', 'Véhicule assigné avec succès.');
    }

    /**
     * Remove a vehicle from a subcontractor
     */
    public function removeVehicle(User $subcontractor, Vehicle $vehicle)
    {
        if ($vehicle->subcontractor_id !== $subcontractor->id) {
            return back()->with('error', 'Ce véhicule n\'appartient pas à ce sous-traitant.');
        }

        $vehicle->update(['subcontractor_id' => null]);

        return back()->with('success', 'Véhicule retiré avec succès.');
    }

    /**
     * Get available drivers for assignment
     */
    public function getAvailableDrivers()
    {
        $drivers = User::byRole('driver')
            ->whereDoesntHave('driverAssignments', function ($query) {
                $query->where('status', 'active');
            })
            ->select('id', 'name', 'email', 'phone')
            ->get();

        return response()->json($drivers);
    }

    /**
     * Get available vehicles for assignment
     */
    public function getAvailableVehicles()
    {
        $vehicles = Vehicle::whereNull('subcontractor_id')
            ->where('status', 'available')
            ->select('id', 'name', 'registration_number', 'type', 'brand', 'model')
            ->get();

        return response()->json($vehicles);
    }
}
