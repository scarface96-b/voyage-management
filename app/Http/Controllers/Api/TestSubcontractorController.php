<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class TestSubcontractorController extends Controller
{
    /**
     * Display a listing of subcontractors for testing
     */
    public function index(): JsonResponse
    {
        try {
            // Get users with sous_traitant role
            $sousTraitantRole = Role::where('name', 'sous_traitant')->first();
            
            if (!$sousTraitantRole) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'No sous_traitant role found'
                ]);
            }

            $subcontractors = User::where('role_id', $sousTraitantRole->id)
                ->select('id', 'name', 'email', 'phone', 'address', 'city', 'postal_code', 'status', 'created_at')
                ->withCount([
                    'ownedVehicles as vehicles_count',
                    'drivers as drivers_count',
                    'assignedVoyages as voyages_count'
                ])
                ->get()
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone,
                        'address' => $user->address,
                        'city' => $user->city,
                        'postal_code' => $user->postal_code,
                        'status' => $user->status ?? 'active',
                        'company' => $user->company ?? null,
                        'drivers_count' => $user->drivers_count ?? 0,
                        'vehicles_count' => $user->vehicles_count ?? 0,
                        'voyages_count' => $user->voyages_count ?? 0,
                        'created_at' => $user->created_at
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $subcontractors
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading subcontractors: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created subcontractor for testing
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Simple validation without form request
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'phone' => ['nullable', 'string', 'max:20'],
                'company' => ['nullable', 'string', 'max:255'],
                'address' => ['nullable', 'string', 'max:255'],
                'city' => ['nullable', 'string', 'max:100'],
                'postal_code' => ['nullable', 'string', 'max:10'],
                'country' => ['nullable', 'string', 'max:100'],
                'status' => ['nullable', 'in:available,busy,on_leave,inactive'],
                'contact_person' => ['nullable', 'string', 'max:255'],
                'specialization' => ['nullable', 'string', 'max:255'],
                'notes' => ['nullable', 'string', 'max:1000'],
            ]);

            // Get or create sous_traitant role
            $sousTraitantRole = Role::firstOrCreate(
                ['name' => 'sous_traitant'],
                ['display_name' => 'Sous-traitant', 'description' => 'Subcontractor role']
            );

            // Create the subcontractor user
            $subcontractor = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make('password123'), // Default password for testing
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'status' => $validated['status'] ?? 'available',
                'role_id' => $sousTraitantRole->id,
                // Store additional fields in a JSON column or separate fields if they exist
                'notes' => $validated['notes'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sous-traitant créé avec succès.',
                'data' => [
                    'id' => $subcontractor->id,
                    'name' => $subcontractor->name,
                    'email' => $subcontractor->email,
                    'phone' => $subcontractor->phone,
                    'address' => $subcontractor->address,
                    'city' => $subcontractor->city,
                    'postal_code' => $subcontractor->postal_code,
                    'status' => $subcontractor->status,
                    'company' => $validated['company'] ?? null,
                    'drivers_count' => 0,
                    'vehicles_count' => 0,
                    'voyages_count' => 0,
                    'created_at' => $subcontractor->created_at
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du sous-traitant: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified subcontractor for testing
     */
    public function show($id): JsonResponse
    {
        try {
            $subcontractor = User::find($id);
            
            if (!$subcontractor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sous-traitant non trouvé.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $subcontractor->id,
                    'name' => $subcontractor->name,
                    'email' => $subcontractor->email,
                    'phone' => $subcontractor->phone,
                    'address' => $subcontractor->address,
                    'city' => $subcontractor->city,
                    'postal_code' => $subcontractor->postal_code,
                    'status' => $subcontractor->status,
                    'created_at' => $subcontractor->created_at
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du sous-traitant: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified subcontractor for testing
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $subcontractor = User::find($id);
            
            if (!$subcontractor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sous-traitant non trouvé.'
                ], 404);
            }

            $validated = $request->validate([
                'name' => ['sometimes', 'string', 'max:255'],
                'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
                'phone' => ['nullable', 'string', 'max:20'],
                'address' => ['nullable', 'string', 'max:255'],
                'city' => ['nullable', 'string', 'max:100'],
                'postal_code' => ['nullable', 'string', 'max:10'],
                'status' => ['nullable', 'in:available,busy,on_leave,inactive'],
            ]);

            $subcontractor->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Sous-traitant mis à jour avec succès.',
                'data' => [
                    'id' => $subcontractor->id,
                    'name' => $subcontractor->name,
                    'email' => $subcontractor->email,
                    'phone' => $subcontractor->phone,
                    'address' => $subcontractor->address,
                    'city' => $subcontractor->city,
                    'postal_code' => $subcontractor->postal_code,
                    'status' => $subcontractor->status
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du sous-traitant: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified subcontractor for testing
     */
    public function destroy($id): JsonResponse
    {
        try {
            $subcontractor = User::find($id);
            
            if (!$subcontractor) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sous-traitant non trouvé.'
                ], 404);
            }

            $subcontractor->delete();

            return response()->json([
                'success' => true,
                'message' => 'Sous-traitant supprimé avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du sous-traitant: ' . $e->getMessage()
            ], 500);
        }
    }
}
