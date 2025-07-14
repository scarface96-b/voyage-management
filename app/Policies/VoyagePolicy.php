<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Voyage;
use Illuminate\Auth\Access\HandlesAuthorization;

class VoyagePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return in_array($user->role->name, ['admin', 'sous_traitant']);
    }

    public function view(User $user, Voyage $voyage)
    {
        if ($user->role->name === 'admin') {
            return true;
        }

        return $voyage->sous_traitant_id === $user->id;
    }

    public function create(User $user)
    {
        return in_array($user->role->name, ['admin', 'sous_traitant']);
    }

    public function update(User $user, Voyage $voyage)
    {
        if ($user->role->name === 'admin') {
            return true;
        }

        return $voyage->sous_traitant_id === $user->id;
    }

    public function delete(User $user, Voyage $voyage)
    {
        return $user->role->name === 'admin';
    }

    public function assign(User $user, Voyage $voyage)
    {
        return $user->role->name === 'admin';
    }

    public function validateAttribution(User $user, Voyage $voyage)
    {
        if ($user->role->name === 'admin') {
            return true;
        }

        return $voyage->sous_traitant_id === $user->id;
    }

    public function validateDecrochage(User $user, Voyage $voyage)
    {
        if ($user->role->name === 'admin') {
            return true;
        }

        return $voyage->sous_traitant_id === $user->id;
    }

    public function validateCmr(User $user, Voyage $voyage)
    {
        if ($user->role->name === 'admin') {
            return true;
        }

        return $voyage->sous_traitant_id === $user->id;
    }

    public function viewStatistics(User $user)
    {
        return $user->role->name === 'admin';
    }
}
