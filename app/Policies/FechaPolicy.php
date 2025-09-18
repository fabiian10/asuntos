<?php

namespace App\Policies;

use App\Models\Fecha;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FechaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        //return $user->checkPermissionTo('view-any Fecha');
        return $user->hasAnyRole(['Administrador', 'Juridico', 'Abogado']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Fecha $fecha): bool
    {
        //return $user->checkPermissionTo('view Fecha');
        return $user->hasAnyRole(['Administrador', 'Juridico', 'Abogado']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Fecha');
        //return $user->hasAnyRole(['Administrador', 'Juridico', 'Abogado']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Fecha $fecha): bool
    {
        //return $user->checkPermissionTo('update Fecha');
        return $user->hasAnyRole(['Administrador', 'Juridico']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Fecha $fecha): bool
    {
        //return $user->checkPermissionTo('delete Fecha');
        return $user->hasAnyRole(['Administrador', 'Juridico']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Fecha $fecha): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Fecha $fecha): bool
    {
        return false;
    }
}
