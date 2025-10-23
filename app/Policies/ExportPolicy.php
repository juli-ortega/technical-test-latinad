<?php

namespace App\Policies;

use App\Models\Export;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ExportPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Export $export): Response
    {
        return $user->id === $export->user_id
            ? Response::allow()
            : Response::deny('No tienes permiso para ver este export.');
    }

    public function download(User $user, Export $export): Response
    {
        return $user->id === $export->user_id
            ? Response::allow()
            : Response::deny('No tienes permiso para descargar este export.');
    }
}
