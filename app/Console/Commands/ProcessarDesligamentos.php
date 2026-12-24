<?php

namespace App\Console\Commands;

use App\Services\DesligamentoFlowService;
use Illuminate\Console\Command;

/**
 * RF24: executa automaticamente as revogações de acesso agendadas
 * (Desligamento::acesso_bloqueado_em) cujo horário já chegou — bloqueia o
 * colaborador, envia equipamentos para avaliação de devolução e desvincula
 * chips (RF25), de forma confidencial e sem notificar o colaborador.
 */
class ProcessarDesligamentos extends Command
{
    protected $signature = 'desligamentos:processar';

    protected $description = 'Executa automaticamente revogações de acesso agendadas (RF24) cujo horário já chegou';

    public function handle(): int
    {
        $total = DesligamentoFlowService::executarAgendamentosVencidos();

        $this->info("Revogações executadas automaticamente: {$total}.");

        return self::SUCCESS;
    }
}
