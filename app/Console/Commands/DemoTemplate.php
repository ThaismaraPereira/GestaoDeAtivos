<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

/** Gera o modelo SQLite (migrations + dados fictícios) copiado para cada visitante da demo. */
class DemoTemplate extends Command
{
    protected $signature = 'demo:template';

    protected $description = 'Gera storage/demo/template.sqlite com os dados de exemplo da demonstração';

    public function handle(): int
    {
        $destino = config('demo.template');
        $temp = $destino.'.tmp';
        @mkdir(dirname($destino), 0775, true);
        @unlink($temp);
        touch($temp);

        config(['database.connections.demo_template' => [
            'driver' => 'sqlite', 'database' => $temp, 'prefix' => '', 'foreign_key_constraints' => true,
        ]]);
        $anterior = DB::getDefaultConnection();
        DB::setDefaultConnection('demo_template');

        try {
            Artisan::call('migrate', ['--database' => 'demo_template', '--force' => true]);
            Artisan::call('db:seed', ['--database' => 'demo_template', '--force' => true]);
        } finally {
            DB::purge('demo_template');
            DB::setDefaultConnection($anterior);
        }

        rename($temp, $destino); // troca atômica: visitantes nunca copiam um modelo pela metade
        $this->info('Modelo da demo gerado em '.$destino);

        return self::SUCCESS;
    }
}
