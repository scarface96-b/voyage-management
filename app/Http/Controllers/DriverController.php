<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DriverController extends Controller
{
    /**
     * Display a listing of drivers.
     */
    public function index(): JsonResponse
    {
        $drivers = User::whereHas('role', function ($query) {
            $query->where('name', 'driver');
        })->get();

        return response()->json([
            'success' => true,
            'data' => $drivers,
        ]);
    }

    /**
     * Show the form for creating a new driver.
     */
    public function create()
    {
        return view('drivers.create');
    }

    /**
     * Store a newly created driver in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $driver = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role_id' => 3, // Assuming role_id 3 is for drivers
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Driver created successfully',
            'data' => $driver,
        ]);
    }

    /**
     * Display the specified driver.
     */
    public function show(User $driver): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $driver,
        ]);
    }

    /**
     * Show the form for editing the specified driver.
     */
    public function edit(User $driver)
    {
        return view('drivers.edit', compact('driver'));
    }

    /**
     * Update the specified driver in storage.
     */
    public function update(Request $request, User $driver): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $driver->id,
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $driver->name = $validated['name'];
        $driver->email = $validated['email'];
        if (!empty($validated['password'])) {
            $driver->password = bcrypt($validated['password']);
        }
        $driver->save();

        return response()->json([
            'success' => true,
            'message' => 'Driver updated successfully',
            'data' => $driver,
        ]);
    }

    /**
     * Remove the specified driver from storage.
     */
    public function destroy(User $driver): JsonResponse
    {
        $driver->delete();

        return response()->json([
            'success' => true,
            'message' => 'Driver deleted successfully',
        ]);
    }
}
