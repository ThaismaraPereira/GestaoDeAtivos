<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * Ambiente de demonstração (ativos.locuscode.tech): qualquer visitante pode
 * criar/editar/excluir dados livremente durante o uso, mas nada deve
 * permanecer indefinidamente num banco público. Este comando recria o
 * schema do zero e repõe a massa de dados de demonstração (DemoDataSeeder),
 * limitando a "sujeira" de testes à janela entre execuções agendadas.
 *
 * Guardado por APP_ENV=demo para nunca rodar por engano contra um banco
 * de produção ou de desenvolvimento local — mesmo que o agendamento seja
 * dessa forma copiado/adaptado para outro ambiente no futuro.
 */
class ResetDemoDatabase extends Command
{
    protected $signature = 'demo:reset';

    protected $description = 'Recria o banco e repõe os dados de demonstração (somente no ambiente de demo)';

    public function handle(): int
    {
        if (! app()->environment('demo')) {
            $this->error('Este comando só pode ser executado com APP_ENV=demo. Nada foi alterado.');

            return self::FAILURE;
        }

        Artisan::call('migrate:fresh', [
            '--seed' => true,
            '--force' => true,
        ]);

        Log::info('Ambiente de demonstração resetado (demo:reset).');
        $this->info('Banco de demonstração recriado e repovoado com sucesso.');

        return self::SUCCESS;
    }
}
