<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        // Comment out middleware for testing endpoints
        // $this->middleware('auth:sanctum');
        // $this->middleware('admin')->except(['show']);
    }

    /**
     * Display a listing of users
     */
    public function index(Request $request): JsonResponse
    {
        $query = User::with('role');

        // Filter by role if specified
        if ($request->has('role')) {
            $query->byRole($request->role);
        }

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(15);

        return response()->json([
            'data' => $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role->name,
                    'created_at' => $user->created_at->format('Y-m-d H:i:s'),
                ];
            }),
            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ]
        ]);
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,driver',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'role.required' => 'Le rôle est obligatoire.',
            'role.in' => 'Le rôle doit être admin ou driver.',
        ]);

        $role = Role::where('name', $request->role)->first();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->id,
            'email_verified_at' => now(),
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->name,
                'created_at' => $user->created_at->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }

    /**
     * Display the specified user
     */
    public function show(User $user): JsonResponse
    {
        $user->load('role');

        return response()->json([
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->name,
                'created_at' => $user->created_at->format('Y-m-d H:i:s'),
                'voyages_count' => $user->voyagesSousTraitant()->count(),
            ]
        ]);
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,driver',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'role.required' => 'Le rôle est obligatoire.',
            'role.in' => 'Le rôle doit être admin ou driver.',
        ]);

        $role = Role::where('name', $request->role)->first();

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $role->id,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return response()->json([
            'message' => 'Utilisateur mis à jour avec succès',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->name,
                'updated_at' => $user->updated_at->format('Y-m-d H:i:s'),
            ]
        ]);
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user): JsonResponse
    {
        // Prevent deletion if user has active voyages
        $activeVoyagesCount = $user->voyagesSousTraitant()
            ->whereNotIn('status', ['complet'])
            ->count();

        if ($activeVoyagesCount > 0) {
            return response()->json([
                'message' => 'Impossible de supprimer cet utilisateur car il a des voyages actifs.'
            ], 422);
        }

        $user->delete();

        return response()->json([
            'message' => 'Utilisateur supprimé avec succès'
        ]);
    }

    /**
     * Get available drivers for assignment
     */
    public function availableDrivers(): JsonResponse
    {
        $drivers = User::byRole('driver')
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return response()->json([
            'data' => $drivers
        ]);
    }

    /**
     * Get all drivers with detailed information
     */
    public function drivers(Request $request): JsonResponse
    {
        $query = User::byRole('driver');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('license_number', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by license type
        if ($request->has('license_type')) {
            $query->where('license_type', $request->license_type);
        }

        $drivers = $query->orderBy('name')->get();

        return response()->json([
            'data' => $drivers->map(function ($driver) {
                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'email' => $driver->email,
                    'phone' => $driver->phone,
                    'status' => $driver->status ?? 'available',
                    'license_number' => $driver->license_number,
                    'license_type' => $driver->license_type,
                    'license_expiry' => $driver->license_expiry,
                    'experience_years' => $driver->experience_years,
                    'rating' => $driver->rating,
                    'total_voyages' => $driver->voyagesSousTraitant()->count(),
                    'created_at' => $driver->created_at->format('Y-m-d H:i:s'),
                ];
            }),
            'total' => $drivers->count()
        ]);
    }

    /**
     * Store a new driver with comprehensive information
     */
    public function storeDriver(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'license_number' => 'required|string|max:50|unique:users',
            'license_type' => 'required|string|max:10',
            'status' => 'required|in:available,busy,on_leave,inactive',
            'date_of_birth' => 'nullable|date',
            'nationality' => 'nullable|string|max:10',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'license_issued' => 'nullable|date',
            'license_expiry' => 'nullable|date|after:license_issued',
            'hire_date' => 'nullable|date',
            'employment_type' => 'nullable|in:full_time,part_time,contract,freelance,temporary',
            'experience_years' => 'nullable|integer|min:0|max:50',
            'hourly_rate' => 'nullable|numeric|min:0',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relationship' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:1000',
            'certifications' => 'nullable|array',
            'subcontractor_id' => 'nullable|integer|exists:users,id',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'license_number.required' => 'Le numéro de permis est obligatoire.',
            'license_number.unique' => 'Ce numéro de permis est déjà utilisé.',
            'license_type.required' => 'Le type de permis est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
            'license_expiry.after' => 'La date d\'expiration doit être après la date de délivrance.',
        ]);

        // Get driver role
        $driverRole = Role::where('name', 'driver')->first();
        if (!$driverRole) {
            return response()->json([
                'message' => 'Rôle chauffeur non trouvé.'
            ], 500);
        }

        // Create driver with provided password
        $driver = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $driverRole->id,
            'status' => $request->status,
            'license_number' => $request->license_number,
            'license_type' => $request->license_type,
            'license_issued' => $request->license_issued,
            'license_expiry' => $request->license_expiry,
            'date_of_birth' => $request->date_of_birth,
            'nationality' => $request->nationality,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'hire_date' => $request->hire_date,
            'employment_type' => $request->employment_type,
            'experience_years' => $request->experience_years,
            'hourly_rate' => $request->hourly_rate,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_phone' => $request->emergency_contact_phone,
            'emergency_contact_relationship' => $request->emergency_contact_relationship,
            'notes' => $request->notes,
            'certifications' => $request->certifications ? json_encode($request->certifications) : null,
            'subcontractor_id' => $request->subcontractor_id,
            'email_verified_at' => now(),
        ]);

        return response()->json([
            'message' => 'Chauffeur créé avec succès',
            'data' => [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'status' => $driver->status,
                'license_number' => $driver->license_number,
                'license_type' => $driver->license_type,
                'created_at' => $driver->created_at->format('Y-m-d H:i:s'),
            ]
        ], 201);
    }
}
