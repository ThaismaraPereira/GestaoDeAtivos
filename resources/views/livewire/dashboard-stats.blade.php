<div class="space-y-10">
    @foreach ($secoes as $secao)
        <section>
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-slate-500">{{ $secao['titulo'] }}</h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($secao['cards'] as $card)
                    @php
                        $tom = $card['tom'] ?? 'slate';
                        $badgeMap = [
                            'slate' => 'bg-slate-100 text-slate-600',
                            'red'   => 'bg-red-100 text-red-600',
                            'amber' => 'bg-amber-100 text-amber-700',
                            'indigo'=> 'bg-indigo-100 text-indigo-600',
                            'green' => 'bg-green-100 text-green-600',
                        ];
                        $valorMap = [
                            'slate' => 'text-slate-700',
                            'red'   => 'text-red-600',
                            'amber' => 'text-amber-700',
                            'indigo'=> 'text-indigo-600',
                            'green' => 'text-green-600',
                        ];
                        $url = $card['url'] ?? null;
                    @endphp
                    @if ($url)
                        <a href="{{ $url }}" wire:navigate class="group flex items-start gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md hover:border-indigo-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg {{ $badgeMap[$tom] }}" aria-hidden="true">
                                <x-icon :name="$card['icone']" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-slate-500 group-hover:text-slate-600">{{ $card['label'] }}</p>
                                <p class="mt-1.5 text-3xl font-bold {{ $valorMap[$tom] }} tabular-nums">{{ $card['valor'] }}</p>
                            </div>
                        </a>
                    @else
                        <div class="flex items-start gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg {{ $badgeMap[$tom] }}" aria-hidden="true">
                                <x-icon :name="$card['icone']" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                                <p class="mt-1.5 text-3xl font-bold {{ $valorMap[$tom] }} tabular-nums">{{ $card['valor'] }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @endforeach

    {{-- Seção de alertas (garantias/licenças vencendo) --}}
    @php
        $garantiasVencendo = \App\Models\Equipamento::whereNotNull('garantia_ate')
            ->whereBetween('garantia_ate', [now(), now()->addDays(30)])
            ->count();
        $licencasVencendo = \App\Models\Licenca::whereNotNull('validade')
            ->whereBetween('validade', [now(), now()->addDays(30)])
            ->count();
        $totalAlertas = $garantiasVencendo + $licencasVencendo;
    @endphp

    @if ($totalAlertas > 0)
        <section class="rounded-xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-600" aria-hidden="true">
                    <x-icon name="alert-triangle" class="h-5 w-5" />
                </span>
                <div>
                    <h3 class="text-sm font-semibold text-amber-900">Atenção: vencimentos próximos</h3>
                    <p class="mt-1 text-sm text-amber-700">
                        @if ($garantiasVencendo > 0)
                            <strong>{{ $garantiasVencendo }}</strong> equipamento(s) com garantia vencendo em até 30 dias.
                        @endif
                        @if ($licencasVencendo > 0)
                            &nbsp;
                            <strong>{{ $licencasVencendo }}</strong> licença(s) vencendo em até 30 dias.
                        @endif
                    </p>
                </div>
            </div>
        </section>
    @endif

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
                            <div class="{{ $linha['cor'] }}" style="width: {{ $linha['percentual'] }}%" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <dl class="mt-5 space-y-3">
                        @foreach ($distribuicaoEquipamentos as $linha)
                            <div class="flex items-center gap-2.5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $linha['cor'] }}" aria-hidden="true"></span>
                                <dt class="flex-1 text-sm text-slate-600">{{ $linha['label'] }}</dt>
                                <dd class="text-sm font-semibold text-slate-800 tabular-nums">{{ $linha['total'] }} <span class="font-normal text-slate-400">({{ $linha['percentual'] }}%)</span></dd>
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
                            <div class="{{ $linha['cor'] }}" style="width: {{ $linha['percentual'] }}%" aria-hidden="true"></div>
                        @endforeach
                    </div>

                    <dl class="mt-5 space-y-3">
                        @foreach ($distribuicaoDepartamentos as $linha)
                            <div class="flex items-center gap-2.5">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $linha['cor'] }}" aria-hidden="true"></span>
                                <dt class="flex-1 text-sm text-slate-600">{{ $linha['label'] }}</dt>
                                <dd class="text-sm font-semibold text-slate-800 tabular-nums">{{ $linha['total'] }} <span class="font-normal text-slate-400">({{ $linha['percentual'] }}%)</span></dd>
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
