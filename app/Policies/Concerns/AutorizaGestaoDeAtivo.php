<?php

namespace App\Policies\Concerns;

use App\Models\User;
use App\Support\Roles;

/**
 * Regra de autorização compartilhada por Equipamento, Licença e Chip:
 * visualização restrita a Admin TI / Admin TI Backup / Colaborador — os
 * únicos atores do diagrama de casos de uso do Módulo de Ativos na
 * Proposta_Validacao.pdf (RH e demais perfis não constam nesse diagrama).
 * Só Admin TI / Admin TI Backup podem criar ou editar; só Admin TI pode
 * excluir. Extraído para trait porque as 3 Policies tinham exatamente essa
 * mesma lógica (DRY).
 */
trait AutorizaGestaoDeAtivo
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP, Roles::COLABORADOR]);
    }

    public function view(User $user, $model): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole([Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP]);
    }

    public function update(User $user, $model): bool
    {
        return $user->hasAnyRole([Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP]);
    }

    public function delete(User $user, $model): bool
    {
        return $user->hasRole(Roles::ADMIN_TI);
    }
}
