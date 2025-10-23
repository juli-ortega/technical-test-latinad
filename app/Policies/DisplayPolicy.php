<?php

namespace App\Policies;

use App\Models\Display;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DisplayPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view their displays
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Display $display): Response
    {
        return $user->id === $display->user_id
            ? Response::allow()
            : Response::deny('No tienes permiso para ver esta pantalla.');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // All authenticated users can create displays
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Display $display): Response
    {
        return $user->id === $display->user_id
            ? Response::allow()
            : Response::deny('No tienes permiso para actualizar esta pantalla.');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Display $display): Response
    {
        return $user->id === $display->user_id
            ? Response::allow()
            : Response::deny('No tienes permiso para eliminar esta pantalla.');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Display $display): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Display $display): bool
    {
        return false;
    }
}
