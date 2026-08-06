<?php

namespace App\Policies\Concerns;

use App\Models\User;
use App\Support\Roles;

/**
 * Regra de autorização compartilhada por Equipamento, Licença e Chip:
 * qualquer usuário autenticado pode visualizar; só Admin TI / Admin TI
 * Backup podem criar ou editar; só Admin TI pode excluir. Extraído para
 * trait porque as 3 Policies tinham exatamente essa mesma lógica (DRY).
 */
trait AutorizaGestaoDeAtivo
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, $model): bool
    {
        return true;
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
