<?php

namespace Database\Seeders;

use App\Models\VagaStatusSeletivo;
use Illuminate\Database\Seeder;

/**
 * Etapas seletivas padrão (RF19) — ponto de partida editável pelo RH via
 * /vagas/status-seletivo. Não são fixas: o RH pode desativar, reordenar
 * ou cadastrar novas a qualquer momento.
 */
class VagaStatusSeletivoSeeder extends Seeder
{
    public function run(): void
    {
        // Nomes em snake_case propositalmente — mantêm compatibilidade com
        // as transições automáticas do scheduler (vagas:processar-status),
        // que já procuram por esses valores exatos. O RH pode renomear,
        // reordenar ou cadastrar novas etapas livremente a partir daqui;
        // só essas transições automáticas específicas dependem do texto.
        $etapas = [
            ['nome' => 'triagem', 'ordem' => 1],
            ['nome' => 'triagem_aprovada', 'ordem' => 2],
            ['nome' => 'entrevista_agendada', 'ordem' => 3],
            ['nome' => 'entrevista_realizada', 'ordem' => 4],
            ['nome' => 'teste_tecnico', 'ordem' => 5],
            ['nome' => 'aguardando_resultado', 'ordem' => 6],
        ];

        foreach ($etapas as $etapa) {
            VagaStatusSeletivo::firstOrCreate(['nome' => $etapa['nome']], $etapa);
        }
    }
}
