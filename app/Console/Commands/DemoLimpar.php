<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/** Apaga as cópias de visitantes da demo sem acesso há mais de demo.ttl_minutos. */
class DemoLimpar extends Command
{
    protected $signature = 'demo:limpar';

    protected $description = 'Remove bancos de visitantes da demonstração inativos';

    public function handle(): int
    {
        $limite = time() - config('demo.ttl_minutos') * 60;
        $apagados = 0;

        foreach (glob(config('demo.pasta_visitantes').'/*.sqlite') ?: [] as $arquivo) {
            if (filemtime($arquivo) < $limite && @unlink($arquivo)) {
                $apagados++;
            }
        }

        $this->info("$apagados cópia(s) removida(s).");

        return self::SUCCESS;
    }
}
