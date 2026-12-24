<div>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Resultados da Pesquisa de Satisfação</h1>
            <p class="mt-1 text-sm text-stone-500">Indicadores agregados das respostas enviadas pelos usuários (escala Likert 1 a 5).</p>
        </div>
        <a href="{{ route('pesquisa-satisfacao.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-stone-500 hover:text-stone-700">← Responder pesquisa</a>
    </div>

    <div class="grid grid-cols-1 gap-px bg-stone-200 sm:grid-cols-3">
        <div class="bg-white px-5 py-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-500">Total de respostas</p>
            <p class="mt-1.5 font-mono text-3xl font-semibold tabular-nums text-stone-900">{{ $total }}</p>
        </div>
        <div class="bg-white px-5 py-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-500">Usuários cadastrados</p>
            <p class="mt-1.5 font-mono text-3xl font-semibold tabular-nums text-stone-900">{{ $totalUsuarios }}</p>
        </div>
        <div class="bg-white px-5 py-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-500">Taxa de participação</p>
            <p class="mt-1.5 font-mono text-3xl font-semibold tabular-nums text-stone-900">
                {{ $totalUsuarios > 0 ? min(100, round(($total / $totalUsuarios) * 100, 1)) : 0 }}%
            </p>
        </div>
    </div>

    @if ($total === 0)
        <div class="rounded-md border border-stone-200 bg-white p-8 text-center text-sm text-stone-500">
            Nenhuma resposta registrada ainda.
        </div>
    @else
        <div class="space-y-6">
            @foreach ($perguntas as $campo => $titulo)
                <section class="rounded-md border border-stone-200 bg-white p-6 sm:p-7">
                    <div class="mb-5 flex flex-wrap items-baseline justify-between gap-2">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-stone-500">{{ $titulo }}</h2>
                        <p class="text-sm text-stone-700">
                            Média: <span class="text-lg font-bold text-brand-600 tabular-nums">{{ number_format($medias[$campo], 2, ',', '.') }}</span>
                        </p>
                    </div>

                    {{-- Distribuição 1..5: barra horizontal por nota. --}}
                    <dl class="space-y-2">
                        @foreach ($distribuicoes[$campo] as $linha)
                            <div class="flex items-center gap-3">
                                <dt class="w-16 shrink-0 text-xs font-medium text-stone-600 tabular-nums">Nota {{ $linha['nota'] }}</dt>
                                <div class="h-3 flex-1 overflow-hidden rounded-full bg-stone-100">
                                    <div class="h-full rounded-full bg-brand-600" style="width: {{ $linha['percentual'] }}%"></div>
                                </div>
                                <dd class="w-20 shrink-0 text-right text-xs text-stone-600 tabular-nums">{{ $linha['total'] }} ({{ $linha['percentual'] }}%)</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endforeach
        </div>

        <section class="mt-6 rounded-md border border-stone-200 bg-white p-6 sm:p-7">
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-500">Comentários recentes</h2>

            @if ($comentarios->isEmpty())
                <p class="text-sm text-stone-500">Nenhum comentário enviado.</p>
            @else
                <ul class="space-y-4">
                    @foreach ($comentarios as $resposta)
                        <li class="rounded-md border border-stone-100 bg-stone-50 p-4">
                            <p class="text-sm text-stone-700">{{ $resposta->comentario }}</p>
                            <p class="mt-1.5 text-xs text-stone-500">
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
