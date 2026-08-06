<?php

namespace App\Policies;

use App\Models\User;
use App\Support\Roles;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(Roles::ADMIN_TI);
    }

    public function view(User $user, User $model): bool
    {
        return $user->hasRole(Roles::ADMIN_TI);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(Roles::ADMIN_TI);
    }

    public function update(User $user, User $model): bool
    {
        return $user->hasRole(Roles::ADMIN_TI);
    }

    /** Ninguém pode desativar a própria conta por engano. */
    public function desativar(User $user, User $model): bool
    {
        return $user->hasRole(Roles::ADMIN_TI) && $user->isNot($model);
    }
}
