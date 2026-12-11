<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class CriarTokenApi extends Command
{
    protected $signature = 'api:token
                            {email : E-mail do usuário}
                            {nome : Nome do token}
                            {--abilities=* : Lista de abilities (ex.: leitura escrita)}';
    protected $description = 'Cria um token de API Sanctum para um usuário';

    public function handle(): int
    {
        $email = $this->argument('email');
        $nome = $this->argument('nome');
        $abilities = $this->option('abilities') ?: ['leitura'];

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Usuário com e-mail '{$email}' não encontrado.");

            return 1;
        }

        $token = $user->createToken($nome, $abilities);

        // Imprime o texto puro uma única vez — o desenvolvedor deve copiar
        // antes de fechar o terminal.
        $this->line('');
        $this->warn('IMPORTANTE: guarde este token agora — ele não será exibido novamente.');
        $this->line('');
        $this->info($token->plainTextToken);
        $this->line('');
        $this->info('Usuário: ' . $user->email);
        $this->info('Token : ' . $nome);
        $this->info('Abilities: ' . implode(', ', $abilities));

        return 0;
    }
}
