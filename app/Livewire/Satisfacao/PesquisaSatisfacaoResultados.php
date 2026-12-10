<?php

namespace App\Livewire\Satisfacao;

use App\Models\PesquisaSatisfacao;
use App\Models\User;
use Livewire\Component;

/**
 * Resultados agregados da pesquisa (só Admin TI, ver
 * PesquisaSatisfacaoPolicy). Mostra média por pergunta, total de respostas
 * e a distribuição de 1 a 5 — os indicadores que a proposta leva para a
 * análise dos resultados (metodologia 5.b).
 */
class PesquisaSatisfacaoResultados extends Component
{
    public function mount(): void
    {
        $this->authorize('viewRespostas', PesquisaSatisfacao::class);
    }

    public function render()
    {
        $total = PesquisaSatisfacao::count();

        $medias = [];
        $distribuicoes = [];

        foreach (array_keys(PesquisaSatisfacao::PERGUNTAS) as $campo) {
            $medias[$campo] = $total > 0
                ? round((float) PesquisaSatisfacao::avg($campo), 2)
                : null;

            // Distribuição 1..5 — sempre as 5 faixas, mesmo com zero em alguma.
            $contagem = PesquisaSatisfacao::selectRaw("{$campo} as nota, count(*) as total")
                ->groupBy($campo)
                ->pluck('total', 'nota');

            $distribuicoes[$campo] = collect(range(1, 5))
                ->map(fn (int $nota) => [
                    'nota' => $nota,
                    'total' => (int) ($contagem[$nota] ?? 0),
                    'percentual' => $total > 0 ? round(((int) ($contagem[$nota] ?? 0) / $total) * 100, 1) : 0.0,
                ])
                ->all();
        }

        $comentarios = PesquisaSatisfacao::with('usuario')
            ->whereNotNull('comentario')
            ->latest('created_at')
            ->limit(20)
            ->get();

        return view('livewire.satisfacao.pesquisa-satisfacao-resultados', [
            'perguntas' => PesquisaSatisfacao::PERGUNTAS,
            'total' => $total,
            'medias' => $medias,
            'distribuicoes' => $distribuicoes,
            'comentarios' => $comentarios,
            'totalUsuarios' => User::count(),
        ])->layout('layouts.app', ['title' => 'Resultados da Pesquisa de Satisfação']);
    }
}
