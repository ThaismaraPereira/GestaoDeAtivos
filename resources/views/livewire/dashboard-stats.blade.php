@php
    // Mapa puramente visual (tom -> classes Tailwind) — mesmo padrão já usado
    // em outras telas (ex.: :cores do x-status-badge). Nenhuma regra de
    // negócio aqui: quem decide o tom de cada card é DashboardStats::card().
    $tons = [
        'slate'  => ['badge' => 'bg-slate-100 text-slate-500', 'valor' => 'text-slate-900'],
        'indigo' => ['badge' => 'bg-indigo-100 text-indigo-600', 'valor' => 'text-indigo-600'],
        'amber'  => ['badge' => 'bg-amber-100 text-amber-600', 'valor' => 'text-amber-600'],
        'red'    => ['badge' => 'bg-red-100 text-red-600', 'valor' => 'text-red-600'],
        'green'  => ['badge' => 'bg-green-100 text-green-600', 'valor' => 'text-green-600'],
    ];
@endphp

<div class="space-y-10">
    @foreach ($secoes as $secao)
        <section>
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-slate-500">{{ $secao['titulo'] }}</h2>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($secao['cards'] as $card)
                    <div class="flex items-start gap-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg {{ $tons[$card['tom']]['badge'] }}">
                            <x-icon :name="$card['icone']" />
                        </span>
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                            <p class="mt-1.5 text-2xl font-bold {{ $tons[$card['tom']]['valor'] }}">{{ $card['valor'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <x-icon name="chart-bar" class="h-4 w-4 text-slate-400" />
                <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Equipamentos</h2>
            </div>

            <div class="flex items-center gap-2">
                <label for="dashboard-filtro-tipo" class="text-xs font-medium text-slate-500">Filtrar por tipo</label>
                <select wire:model.live="filtroTipo" id="dashboard-filtro-tipo"
                        class="rounded-lg border border-slate-300 pl-3 pr-10 py-2 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <option value="">Todos os tipos</option>
                    @foreach ($tiposEquipamento as $tipo)
                        <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
            <div>
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Por status</h3>

                @if (empty($distribuicaoEquipamentos))
                    <p class="text-sm text-slate-500">Nenhum equipamento encontrado para este filtro.</p>
                @else
                    <div class="flex h-3 w-full overflow-hidden rounded-full bg-slate-100">
                        @foreach ($distribuicaoEquipamentos as $linha)
                            <div class="{{ $linha['cor'] }}" style="width: {{ $linha['percentual'] }}%"></div>
                        @endforeach
                    </div>

                    <dl class="mt-5 space-y-3">
                        @foreach ($distribuicaoEquipamentos as $linha)
                            <div class="flex items-center gap-2.5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $linha['cor'] }}" aria-hidden="true"></span>
                                <dt class="flex-1 text-sm text-slate-600">{{ $linha['label'] }}</dt>
                                <dd class="text-sm font-semibold text-slate-800">{{ $linha['total'] }} <span class="font-normal text-slate-400">({{ $linha['percentual'] }}%)</span></dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>

            <div>
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Por departamento</h3>

                @if (empty($distribuicaoDepartamentos))
                    <p class="text-sm text-slate-500">Nenhum equipamento encontrado para este filtro.</p>
                @else
                    <div class="flex h-3 w-full overflow-hidden rounded-full bg-slate-100">
                        @foreach ($distribuicaoDepartamentos as $linha)
                            <div class="{{ $linha['cor'] }}" style="width: {{ $linha['percentual'] }}%"></div>
                        @endforeach
                    </div>

                    <dl class="mt-5 space-y-3">
                        @foreach ($distribuicaoDepartamentos as $linha)
                            <div class="flex items-center gap-2.5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $linha['cor'] }}" aria-hidden="true"></span>
                                <dt class="flex-1 text-sm text-slate-600">{{ $linha['label'] }}</dt>
                                <dd class="text-sm font-semibold text-slate-800">{{ $linha['total'] }} <span class="font-normal text-slate-400">({{ $linha['percentual'] }}%)</span></dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>
        </div>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
        <div class="mb-5 flex items-center gap-2">
            <x-icon name="clock" class="h-4 w-4 text-slate-400" />
            <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Atividade recente</h2>
        </div>

        @if (empty($atividadesRecentes))
            <p class="text-sm text-slate-500">Nenhuma atividade registrada ainda.</p>
        @else
            <ul class="grid grid-cols-1 gap-x-10 gap-y-5 sm:grid-cols-2">
                @foreach ($atividadesRecentes as $atividade)
                    <li class="text-sm">
                        <p class="text-slate-700"><span class="font-medium">{{ $atividade['usuario'] }}</span> {{ $atividade['frase'] }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $atividade['quando'] }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
