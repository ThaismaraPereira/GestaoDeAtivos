<div>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Resultados da Pesquisa de Satisfação</h1>
            <p class="mt-1 text-sm text-slate-500">Indicadores agregados das respostas enviadas pelos usuários (escala Likert 1 a 5).</p>
        </div>
        <a href="{{ route('pesquisa-satisfacao.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-700">← Responder pesquisa</a>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total de respostas</p>
            <p class="mt-1.5 text-2xl font-bold text-slate-900 tabular-nums">{{ $total }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Usuários cadastrados</p>
            <p class="mt-1.5 text-2xl font-bold text-slate-900 tabular-nums">{{ $totalUsuarios }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Taxa de participação</p>
            <p class="mt-1.5 text-2xl font-bold text-slate-900 tabular-nums">
                {{ $totalUsuarios > 0 ? min(100, round(($total / $totalUsuarios) * 100, 1)) : 0 }}%
            </p>
        </div>
    </div>

    @if ($total === 0)
        <div class="rounded-xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500 shadow-sm">
            Nenhuma resposta registrada ainda.
        </div>
    @else
        <div class="space-y-6">
            @foreach ($perguntas as $campo => $titulo)
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
                    <div class="mb-5 flex flex-wrap items-baseline justify-between gap-2">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">{{ $titulo }}</h2>
                        <p class="text-sm text-slate-700">
                            Média: <span class="text-lg font-bold text-indigo-600 tabular-nums">{{ number_format($medias[$campo], 2, ',', '.') }}</span>
                        </p>
                    </div>

                    {{-- Distribuição 1..5: barra horizontal por nota. --}}
                    <dl class="space-y-2">
                        @foreach ($distribuicoes[$campo] as $linha)
                            <div class="flex items-center gap-3">
                                <dt class="w-16 shrink-0 text-xs font-medium text-slate-600 tabular-nums">Nota {{ $linha['nota'] }}</dt>
                                <div class="h-3 flex-1 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-indigo-500" style="width: {{ $linha['percentual'] }}%"></div>
                                </div>
                                <dd class="w-20 shrink-0 text-right text-xs text-slate-600 tabular-nums">{{ $linha['total'] }} ({{ $linha['percentual'] }}%)</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endforeach
        </div>

        <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-slate-500">Comentários recentes</h2>

            @if ($comentarios->isEmpty())
                <p class="text-sm text-slate-500">Nenhum comentário enviado.</p>
            @else
                <ul class="space-y-4">
                    @foreach ($comentarios as $resposta)
                        <li class="rounded-lg border border-slate-100 bg-slate-50 p-4">
                            <p class="text-sm text-slate-700">{{ $resposta->comentario }}</p>
                            <p class="mt-1.5 text-xs text-slate-500">
                                {{ $resposta->created_at->format('d/m/Y H:i') }}
                                · satisfação geral {{ $resposta->satisfacao_geral }}/5
                            </p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif
</div>
