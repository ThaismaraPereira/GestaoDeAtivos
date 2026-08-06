<?php

namespace App\Policies;

use App\Models\Candidatura;
use App\Models\User;
use App\Support\Roles;

class CandidaturaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(Roles::MODULO_VAGAS);
    }

    public function view(User $user, Candidatura $candidatura): bool
    {
        return $this->viewAny($user);
    }

    /** Usado para autorizar o download do currículo. */
    public function baixarCurriculo(User $user, Candidatura $candidatura): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Candidatura $candidatura): bool
    {
        return $user->hasAnyRole([Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO]);
    }

    public function delete(User $user, Candidatura $candidatura): bool
    {
        return $user->hasRole(Roles::RH_PRINCIPAL);
    }

    /** LGPD art. 18 — atende pedido de eliminação/anonimização feito pelo titular. */
    public function anonimizar(User $user, Candidatura $candidatura): bool
    {
        return $user->hasAnyRole([Roles::RH_PRINCIPAL, Roles::AUTORIDADE]);
    }
}
