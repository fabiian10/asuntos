<?php

namespace App\Policies;

use App\Models\Juicio;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class JuicioPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Juicio');
        //return $user->hasRole(['Administrador']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Juicio $juicio): bool
    {
        if ($user->hasRole(['Administrador', 'Juridico'])) {
            return true;
        }

        // Abogado solo puede ver los juicios asignados a él
        if ($user->hasRole('Abogado')) {
            return $juicio->user_id === $user->id;
        }

        return false;
        //return $user->hasRole(['Administrador']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Juicio');
        //return $user->hasRole(['Administrador']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Juicio $juicio): bool
    {
        return $user->checkPermissionTo('update Juicio');
        //return $user->hasRole(['Administrador', 'Juridico']);
        //return $user->hasRole(['Administrador']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Juicio $juicio): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Juicio $juicio): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Juicio $juicio): bool
    {
        return false;
    }
}
