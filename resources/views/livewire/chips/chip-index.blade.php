<div>
<x-page-header title="Chips" description="Gerencie os chips e linhas móveis.">
    <x-slot name="action">
        @can('create', App\Models\Chip::class)
            <a href="{{ route('chips.create') }}" wire:navigate
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                + Novo Chip
            </a>
        @endcan
    </x-slot>
</x-page-header>

@if (session('sucesso'))
    <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
@endif
@if (session('erro'))
    <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">{{ session('erro') }}</div>
@endif

{{-- Filtros --}}
<div class="mb-4 flex flex-wrap items-end gap-3">
    <div class="min-w-0 flex-1 sm:max-w-xs">
        <label for="chip-busca" class="mb-1.5 block text-sm font-medium text-slate-700">Buscar</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400" aria-hidden="true">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input wire:model.live.debounce.300ms="search" id="chip-busca" type="text"
                   placeholder="Buscar por número ou operadora…"
                   class="w-full rounded-lg border border-slate-300 pl-9 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
        </div>
    </div>

    <div>
        <label for="chip-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
        <select wire:model.live="filterStatus" id="chip-status"
                class="rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            <option value="">Todos os status</option>
            <option value="ativo">Ativo</option>
            <option value="inativo">Inativo</option>
            <option value="suspenso">Suspenso</option>
        </select>
    </div>

    <div>
        <label for="chip-situacao" class="mb-1.5 block text-sm font-medium text-slate-700">Situação do contrato</label>
        <select wire:model.live="filterSituacao" id="chip-situacao"
                class="rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            <option value="">Todas as situações</option>
            <option value="com_fidelidade">Com fidelidade</option>
            <option value="livre_para_cancelar">Livre para cancelar</option>
        </select>
    </div>
</div>

{{-- Contagem --}}
<p class="mb-3 text-sm text-slate-500">{{ $chips->total() }} chip(s) encontrado(s)</p>
    {{-- Mobile: cards --}}
    <div class="md:hidden space-y-3">
        @forelse ($chips as $chip)
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-mono text-sm font-medium text-slate-800">{{ $chip->numero }}</p>
                        <p class="text-sm text-slate-600">{{ $chip->operadora }}</p>
                        <p class="text-xs text-slate-500">{{ $chip->equipamento?->patrimonio ?? '—' }} · {{ $chip->usuario?->name ?? '—' }}</p>
                    </div>
                    <div class="flex flex-col items-end gap-1">
                        <x-status-badge :status="$chip->status" :cores="[
                            'ativo'    => 'bg-green-100 text-green-700',
                            'inativo'  => 'bg-slate-100 text-slate-600',
                            'suspenso' => 'bg-yellow-100 text-yellow-700',
                        ]" />
                        <x-status-badge :status="$chip->situacaoContrato()" :cores="[
                            'com_fidelidade'      => 'bg-amber-100 text-amber-700',
                            'livre_para_cancelar' => 'bg-green-100 text-green-700',
                        ]" :labels="[
                            'com_fidelidade'      => 'Com fidelidade',
                            'livre_para_cancelar' => 'Livre para cancelar',
                        ]" />
                    </div>
                </div>
                @if ($chip->fidelidade_ate)
                    <p class="mt-2 text-xs text-slate-500 tabular-nums">
                        até {{ $chip->fidelidade_ate->format('d/m/Y') }}
                        @if ($chip->multaAtual() > 0)
                            · multa R$ {{ number_format($chip->multaAtual(), 2, ',', '.') }}
                        @endif
                    </p>
                @endif
                <div class="mt-3 flex items-center justify-end gap-1">
                    @can('update', $chip)
                        <x-icon-button label="Editar chip {{ $chip->numero }}" color="indigo">
                            <x-icon name="pencil" class="h-4 w-4" />
                        </x-icon-button>
                        <a href="{{ route('chips.edit', $chip) }}" wire:navigate class="sr-only">Editar</a>
                    @endcan
                    @can('delete', $chip)
                        <x-icon-button label="Remover chip {{ $chip->numero }}" color="red">
                            <x-icon name="trash" class="h-4 w-4" />
                        </x-icon-button>
                        <button wire:click="deletar({{ $chip->id }})" class="sr-only"
                                wire:confirm="Confirma a remoção do chip {{ $chip->numero }}?">Remover</button>
                    @endcan
                </div>
            </div>
        @empty
            @php $acaoChipMobile = ''; @endphp
            @can('create', App\Models\Chip::class)
                @php $acaoChipMobile = '<a href=\"'.route('chips.create').'\" wire:navigate class=\"inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2\">+ Novo Chip</a>'; @endphp
            @endcan
            <x-empty-state title="Nenhum chip encontrado" message="Cadastre um novo chip para começar." :action="$acaoChipMobile" />
        @endforelse
    </div>

    <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Número</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Operadora</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Situação do contrato</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Equipamento</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Usuário</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($chips as $chip)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs">{{ $chip->numero }}</td>
                        <td class="px-4 py-3">{{ $chip->operadora }}</td>
                        <td class="px-4 py-3">
                            <x-status-badge :status="$chip->status" :cores="[
                                'ativo'    => 'bg-green-100 text-green-700',
                                'inativo'  => 'bg-slate-100 text-slate-600',
                                'suspenso' => 'bg-yellow-100 text-yellow-700',
                            ]" />
                        </td>
                        <td class="px-4 py-3">
                            <x-status-badge :status="$chip->situacaoContrato()" :cores="[
                                'com_fidelidade'      => 'bg-amber-100 text-amber-700',
                                'livre_para_cancelar' => 'bg-green-100 text-green-700',
                            ]" :labels="[
                                'com_fidelidade'      => 'Com fidelidade',
                                'livre_para_cancelar' => 'Livre para cancelar',
                            ]" />
                            @if ($chip->fidelidade_ate)
                                <p class="mt-1 text-xs text-slate-500 tabular-nums">
                                    até {{ $chip->fidelidade_ate->format('d/m/Y') }}
                                    @if ($chip->multaAtual() > 0)
                                        · multa R$ {{ number_format($chip->multaAtual(), 2, ',', '.') }}
                                    @endif
                                </p>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $chip->equipamento?->patrimonio ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $chip->usuario?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-1">
                                @can('update', $chip)
                                    <x-icon-button label="Editar chip {{ $chip->numero }}" color="indigo">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </x-icon-button>
                                    <a href="{{ route('chips.edit', $chip) }}" wire:navigate class="sr-only">Editar</a>
                                @endcan
                                @can('delete', $chip)
                                    <x-icon-button label="Remover chip {{ $chip->numero }}" color="red">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </x-icon-button>
                                    <button wire:click="deletar({{ $chip->id }})" class="sr-only"
                                            wire:confirm="Confirma a remoção do chip {{ $chip->numero }}?">Remover</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @php $acaoChip = ''; @endphp
                            @can('create', App\Models\Chip::class)
                                @php $acaoChip = '<a href=\"'.route('chips.create').'\" wire:navigate class=\"inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2\">+ Novo Chip</a>'; @endphp
                            @endcan
                            <x-empty-state title="Nenhum chip encontrado" message="Cadastre um novo chip para começar." :action="$acaoChip" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $chips->links() }}
    </div>

</div>
