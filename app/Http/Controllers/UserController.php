<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Routing\Controller;  // Add this import

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $users = User::with('role')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        // Récupérer tous les rôles
        $roles = Role::all();
        
        // Récupérer tous les sous-traitants pour le dropdown
        $subcontractors = User::whereHas('role', function($query) {
            $query->where('name', 'sous_traitant');
        })->orderBy('name')->get();
        
        return view('users.create', compact('roles', 'subcontractors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id' => ['required', 'exists:roles,id'],
            'subcontractor_id' => ['nullable', 'exists:users,id']
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id
        ]);

        // Si un sous-traitant est sélectionné et que l'utilisateur est un chauffeur
        if ($request->subcontractor_id && $this->isDriverRole($request->role_id)) {
            \App\Models\SubcontractorDriver::create([
                'subcontractor_id' => $request->subcontractor_id,
                'driver_id' => $user->id,
                'status' => \App\Models\SubcontractorDriver::STATUS_ACTIVE,
                'assigned_date' => now(),
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'Chauffeur créé avec succès.');
    }

    /**
     * Vérifier si le rôle est un rôle de chauffeur
     */
    private function isDriverRole($roleId)
    {
        $role = Role::find($roleId);
        return $role && in_array($role->name, ['driver', 'user']);
    }

    public function edit(User $user)
    {
        if ($user->role->name === 'admin') {
            return redirect()
                ->route('users.index')
                ->with('error', 'Vous ne pouvez pas modifier un administrateur.');
        }

        // Fetch all admin roles and all user roles distinctly
        $roles = Role::whereIn('name', ['admin', 'user'])->orderBy('name')->get();
        // Debug roles data
        // \Log::info('Roles for edit user:', $roles->toArray());
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->role->name === 'admin') {
            return redirect()
                ->route('users.index')
                ->with('error', 'Vous ne pouvez pas modifier un administrateur.');
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role_id' => ['required', 'exists:roles,id']
        ];

        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Rules\Password::defaults()];
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Chauffeur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        if ($user->role->name === 'admin') {
            return redirect()
                ->route('users.index')
                ->with('error', 'Vous ne pouvez pas supprimer un administrateur.');
        }

        // Check if user has any associated voyages
        if ($user->voyagesSousTraitant()->exists() || $user->voyagesFournisseur()->exists()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Ce chauffeur a des voyages associés et ne peut pas être supprimé.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Chauffeur supprimé avec succès.');
    }
}
