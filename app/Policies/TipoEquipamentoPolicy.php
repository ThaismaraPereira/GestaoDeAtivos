<?php

namespace App\Policies;

use App\Models\TipoEquipamento;
use App\Models\User;
use App\Support\Roles;

class TipoEquipamentoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP]);
    }

    public function view(User $user, TipoEquipamento $tipoEquipamento): bool
    {
        return $user->hasAnyRole([Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP]);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(Roles::ADMIN_TI);
    }

    public function update(User $user, TipoEquipamento $tipoEquipamento): bool
    {
        return $user->hasRole(Roles::ADMIN_TI);
    }

    public function delete(User $user, TipoEquipamento $tipoEquipamento): bool
    {
        return $user->hasRole(Roles::ADMIN_TI);
    }
}
