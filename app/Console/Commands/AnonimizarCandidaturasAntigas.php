<?php

namespace App\Console\Commands;

use App\Models\Candidatura;
use App\Services\LgpdAnonimizacaoService;
use Illuminate\Console\Command;

class AnonimizarCandidaturasAntigas extends Command
{
    protected $signature = 'lgpd:anonimizar-candidaturas {--meses=12 : Meses desde a última atualização para considerar a candidatura elegível}';

    protected $description = 'Anonimiza dados pessoais de candidaturas encerradas há muito tempo (LGPD — limitação de retenção)';

    private const STATUS_ENCERRADOS = ['reprovado', 'desistencia', 'proposta_recusada', 'triagem_reprovada'];

    public function handle(): int
    {
        $meses = (int) $this->option('meses');

        $candidaturas = Candidatura::whereIn('status', self::STATUS_ENCERRADOS)
            ->where('updated_at', '<=', now()->subMonths($meses))
            ->where('nome', '!=', 'Candidato anonimizado')
            ->get();

        foreach ($candidaturas as $candidatura) {
            LgpdAnonimizacaoService::anonimizarCandidatura($candidatura, 'retencao_expirada');
        }

        $this->info("Candidaturas anonimizadas: {$candidaturas->count()}.");

        return self::SUCCESS;
    }
}
