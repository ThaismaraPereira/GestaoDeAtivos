<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VagaStatusSeletivo;
use App\Support\Roles;

/** RF19: só o RH cadastra/edita as etapas seletivas flexíveis. */
class VagaStatusSeletivoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO]);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO]);
    }

    public function update(User $user, VagaStatusSeletivo $vagaStatusSeletivo): bool
    {
        return $user->hasAnyRole([Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO]);
    }

    public function delete(User $user, VagaStatusSeletivo $vagaStatusSeletivo): bool
    {
        return $user->hasRole(Roles::RH_PRINCIPAL);
    }
}
