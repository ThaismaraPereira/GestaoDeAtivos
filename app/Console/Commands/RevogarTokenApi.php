<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Laravel\Sanctum\PersonalAccessToken;

class RevogarTokenApi extends Command
{
    protected $signature = 'api:token-revogar
                            {email : E-mail do usuário}
                            {nome? : Nome do token (opcional — revoga todos se omitido)}';
    protected $description = 'Revoga token(s) de API Sanctum de um usuário';

    public function handle(): int
    {
        $email = $this->argument('email');
        $nome = $this->argument('nome');

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Usuário com e-mail '{$email}' não encontrado.");

            return 1;
        }

        $query = PersonalAccessToken::query()
            ->where('tokenable_type', $user->getMorphClass())
            ->where('tokenable_id', $user->id);

        if ($nome) {
            $query->where('name', $nome);
        }

        $tokens = $query->get();

        if ($tokens->isEmpty()) {
            $this->warn("Nenhum token encontrado para '{$email}'" . ($nome ? " com nome '{$nome}'" : '') . '.');

            return 1;
        }

        $total = $tokens->count();
        $tokens->each->delete();

        $this->info("{$total} token(s) revogado(s) para '{$email}'.");

        return 0;
    }
}
