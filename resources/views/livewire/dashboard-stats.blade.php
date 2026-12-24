<div class="space-y-10">
    @foreach ($secoes as $secao)
        <section>
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-stone-500">{{ $secao['titulo'] }}</h2>

            @php
                // Colunas no desktop conforme a quantidade, para não sobrar célula vazia (classes literais para o Tailwind).
                $colunasLg = match (count($secao['cards'])) {
                    1 => 'lg:grid-cols-1',
                    2 => 'lg:grid-cols-2',
                    3 => 'lg:grid-cols-3',
                    default => 'lg:grid-cols-4',
                };
            @endphp
            <div class="grid grid-cols-2 gap-px overflow-hidden rounded-md border border-stone-200 bg-stone-200 {{ $colunasLg }}">
                @foreach ($secoes[$loop->index]['cards'] as $card)
                    @php
                        $tom = $card['tom'] ?? 'stone';
                        $valorClasses = match($tom) {
                            'red'   => 'text-red-600',
                            'amber' => 'text-amber-700',
                            'brand' => 'text-brand-600',
                            'green' => 'text-green-600',
                            default => 'text-stone-700',
                        };
                        $url = $card['url'] ?? null;
                    @endphp
                    @if ($url)
                        <a href="{{ $url }}" wire:navigate
                           class="group flex flex-col gap-3 bg-white px-5 py-4 transition hover:bg-amber-50/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-inset">
                            <span class="flex items-start justify-between gap-2">
                                <span class="text-[11px] font-semibold uppercase leading-tight tracking-wider text-stone-500">{{ $card['label'] }}</span>
                                @if ($card['icone'])
                                    <x-icon :name="$card['icone']" class="h-4 w-4 shrink-0 text-stone-400" aria-hidden="true" />
                                @endif
                            </span>
                            <span class="font-mono text-3xl font-semibold tabular-nums {{ $valorClasses }}">{{ $card['valor'] }}</span>
                        </a>
                    @else
                        <div class="flex flex-col gap-3 bg-white px-5 py-4">
                            <span class="flex items-start justify-between gap-2">
                                <span class="text-[11px] font-semibold uppercase leading-tight tracking-wider text-stone-500">{{ $card['label'] }}</span>
                                @if ($card['icone'])
                                    <x-icon :name="$card['icone']" class="h-4 w-4 shrink-0 text-stone-400" aria-hidden="true" />
                                @endif
                            </span>
                            <span class="font-mono text-3xl font-semibold tabular-nums {{ $valorClasses }}">{{ $card['valor'] }}</span>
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
        <section class="rounded-md border border-amber-200 bg-amber-50 p-5">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center text-amber-600" aria-hidden="true">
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

    <section class="rounded-md border border-stone-200">
        <div class="p-6 sm:p-7">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <x-icon name="chart-bar" class="h-4 w-4 text-stone-400" />
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-stone-500">Equipamentos</h2>
                </div>

                <div class="flex items-center gap-2">
                    <label for="dashboard-filtro-tipo" class="text-xs font-medium text-stone-500">Filtrar por tipo</label>
                    <select wire:model.live="filtroTipo" id="dashboard-filtro-tipo"
                            class="rounded-md border border-stone-300 pl-3 pr-10 py-2 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                        <option value="">Todos os tipos</option>
                        @foreach ($tiposEquipamento as $tipo)
                            <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
                <div>
                    <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-stone-400">Por status</h3>

                    @if (empty($distribuicaoEquipamentos))
                        <p class="text-sm text-stone-500">Nenhum equipamento encontrado para este filtro.</p>
                    @else
                        <div class="flex h-3 w-full overflow-hidden rounded-sm bg-stone-100">
                            @foreach ($distribuicaoEquipamentos as $linha)
                                <div class="{{ $linha['cor'] }}" style="width: {{ $linha['percentual'] }}%" aria-hidden="true"></div>
                            @endforeach
                        </div>

                        <dl class="mt-5 space-y-3">
                            @foreach ($distribuicaoEquipamentos as $linha)
                                <div class="flex items-center gap-2.5">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $linha['cor'] }}" aria-hidden="true"></span>
                                    <dt class="flex-1 text-sm text-stone-600">{{ $linha['label'] }}</dt>
                                    <dd class="text-sm font-semibold text-stone-800 tabular-nums">{{ $linha['total'] }} <span class="font-normal text-stone-400">({{ $linha['percentual'] }}%)</span></dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>

                <div>
                    <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-stone-400">Por departamento</h3>

                    @if (empty($distribuicaoDepartamentos))
                        <p class="text-sm text-stone-500">Nenhum equipamento encontrado para este filtro.</p>
                    @else
                        <div class="flex h-3 w-full overflow-hidden rounded-sm bg-stone-100">
                            @foreach ($distribuicaoDepartamentos as $linha)
                                <div class="{{ $linha['cor'] }}" style="width: {{ $linha['percentual'] }}%" aria-hidden="true"></div>
                            @endforeach
                        </div>

                        <dl class="mt-5 space-y-3">
                            @foreach ($distribuicaoDepartamentos as $linha)
                                <div class="flex items-center gap-2.5">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $linha['cor'] }}" aria-hidden="true"></span>
                                    <dt class="flex-1 text-sm text-stone-600">{{ $linha['label'] }}</dt>
                                    <dd class="text-sm font-semibold text-stone-800 tabular-nums">{{ $linha['total'] }} <span class="font-normal text-stone-400">({{ $linha['percentual'] }}%)</span></dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-md border border-stone-200">
        <div class="p-6 sm:p-7">
            <div class="mb-5 flex items-center gap-2">
                <x-icon name="clock" class="h-4 w-4 text-stone-400" />
                <h2 class="text-sm font-semibold uppercase tracking-wider text-stone-500">Atividade recente</h2>
            </div>

            @if (empty($atividadesRecentes))
                <p class="text-sm text-stone-500">Nenhuma atividade registrada ainda.</p>
            @else
                <ul class="grid grid-cols-1 gap-x-10 gap-y-5 sm:grid-cols-2">
                    @foreach ($atividadesRecentes as $atividade)
                        <li class="text-sm">
                            <p class="text-stone-700"><span class="font-medium">{{ $atividade['usuario'] }}</span> {{ $atividade['frase'] }}</p>
                            <p class="mt-1 text-xs text-stone-500">{{ $atividade['quando'] }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</div>
