<?php

namespace App\Policies;

use App\Models\PesquisaSatisfacao;
use App\Models\User;
use App\Support\Roles;

/**
 * Pesquisa de satisfação (objetivo específico c): responder é aberto a
 * qualquer usuário autenticado — inclusive quem não tem perfil sensível —
 * porque a avaliação do sistema precisa ouvir todos os perfis de uso.
 * Ver os resultados agregados, porém, é restrito ao Admin TI, que é quem
 * leva os indicadores para a gestão.
 */
class PesquisaSatisfacaoPolicy
{
    public function responder(User $user): bool
    {
        // Qualquer conta ativa autenticada responde (middleware 'auth' já
        // garante o login; a conta desativada é barrada pelo EnsureUserIsActive).
        return true;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasRole(Roles::ADMIN_TI);
    }

    public function viewRespostas(User $user): bool
    {
        return $this->viewAny($user);
    }
}
