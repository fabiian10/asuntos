<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Estado;
use App\Models\User;

class EstadoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Estado');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Estado $estado): bool
    {
        return $user->checkPermissionTo('view Estado');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Estado');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Estado $estado): bool
    {
        return $user->checkPermissionTo('update Estado');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Estado $estado): bool
    {
        return $user->checkPermissionTo('delete Estado');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any Estado');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Estado $estado): bool
    {
        return $user->checkPermissionTo('restore Estado');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any Estado');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Estado $estado): bool
    {
        return $user->checkPermissionTo('replicate Estado');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder Estado');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Estado $estado): bool
    {
        return $user->checkPermissionTo('force-delete Estado');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any Estado');
    }
}
