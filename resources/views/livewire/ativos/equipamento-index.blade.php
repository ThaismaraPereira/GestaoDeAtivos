<div>
<x-page-header title="Equipamentos" description="Gerencie os equipamentos de TI cadastrados.">
    <x-slot name="action">
        @can('create', App\Models\Equipamento::class)
            <a href="{{ route('equipamentos.create') }}" wire:navigate
               class="inline-flex items-center justify-center gap-2 rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-1">
                + Novo Equipamento
            </a>
        @endcan
    </x-slot>
</x-page-header>

@if (session('sucesso'))
    <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
@endif

{{-- Filtros --}}
<div class="mb-4 flex flex-col md:flex-row md:items-end gap-3">
    <div class="flex-1 min-w-0">
        <label for="eq-busca" class="mb-1.5 block text-sm font-medium text-stone-700">Buscar</label>
        <input wire:model.live.debounce.300ms="search" id="eq-busca" type="text"
               placeholder="Buscar por patrimônio, marca ou modelo…"
               class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
    </div>
    <div class="flex gap-3">
        <div>
            <label for="eq-status" class="mb-1.5 block text-sm font-medium text-stone-700">Status</label>
            <select wire:model.live="filterStatus" id="eq-status"
                    class="w-40 rounded-md border border-stone-300 pl-3 pr-10 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                <option value="">Todos</option>
                <option value="disponivel">Disponível</option>
                <option value="em_uso">Em uso</option>
                <option value="manutencao">Manutenção</option>
                <option value="aguardando_avaliacao">Aguardando avaliação</option>
                <option value="descartado">Descartado</option>
            </select>
        </div>
        <div>
            <label for="eq-tipo" class="mb-1.5 block text-sm font-medium text-stone-700">Tipo</label>
            <select wire:model.live="filterTipo" id="eq-tipo"
                    class="w-48 rounded-md border border-stone-300 pl-3 pr-10 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                <option value="">Todos</option>
                @foreach ($tipos as $tipo)
                    <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

{{-- Contagem --}}
<p class="mb-3 text-sm text-stone-500">{{ $equipamentos->total() }} equipamento(s) encontrado(s)</p>
    {{-- Mobile: cards --}}
    <div class="md:hidden space-y-3">
        @forelse ($equipamentos as $equipamento)
            <div class="rounded-md border border-stone-200 bg-white p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p><span class="inline-block rounded-sm border border-amber-500/40 bg-amber-50 px-1.5 py-0.5 font-mono text-sm font-medium text-stone-900">{{ $equipamento->patrimonio }}</span></p>
                        <p class="text-sm text-stone-600">{{ $equipamento->marca }} {{ $equipamento->modelo }}</p>
                        <p class="text-xs text-stone-500">{{ $equipamento->tipo?->nome ?? '—' }} · {{ $equipamento->usuario?->name ?? 'Sem usuário' }}</p>
                    </div>
                    <x-status-badge :status="$equipamento->status" :cores="[
                        'disponivel' => 'bg-green-100 text-green-700',
                        'em_uso'     => 'bg-brand-100 text-brand-700',
                        'manutencao' => 'bg-yellow-100 text-yellow-700',
                        'aguardando_avaliacao' => 'bg-amber-100 text-amber-800',
                        'descartado' => 'bg-red-100 text-red-700',
                    ]" :labels="[
                        'disponivel' => 'Disponível',
                        'em_uso'     => 'Em uso',
                        'manutencao' => 'Manutenção',
                        'aguardando_avaliacao' => 'Aguardando avaliação',
                        'descartado' => 'Descartado',
                    ]" />
                </div>
                <div class="mt-3 flex items-center justify-between">
                    @if ($equipamento->garantia_ate)
                        <span class="text-xs {{ $equipamento->garantia_ate->isPast() ? 'text-red-600 font-medium' : 'text-stone-500' }}">
                            Garantia: {{ $equipamento->garantia_ate->format('d/m/Y') }}
                        </span>
                    @else
                        <span class="text-xs text-stone-500">Sem garantia</span>
                    @endif
                    <div class="flex gap-1">
                        @can('update', $equipamento)
                            <x-icon-button label="Editar {{ $equipamento->patrimonio }}" color="brand">
                                <x-icon name="pencil" class="h-4 w-4" />
                            </x-icon-button>
                            <a href="{{ route('equipamentos.edit', $equipamento) }}" wire:navigate class="sr-only">Editar</a>
                        @endcan
                        @can('delete', $equipamento)
                            <button wire:click="deletar({{ $equipamento->id }})"
                                    wire:confirm="Confirma a remoção do equipamento {{ $equipamento->patrimonio }}?"
                                    wire:loading.attr="disabled"
                                    class="inline-flex items-center justify-center rounded-md p-2 text-red-600 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-1 disabled:cursor-wait disabled:opacity-50"
                                    aria-label="Remover {{ $equipamento->patrimonio }}">
                                <x-icon name="trash" class="h-4 w-4" />
                            </button>
                            <span wire:loading wire:target="deletar({{ $equipamento->id }})" class="sr-only">Removendo…</span>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <x-empty-state title="Nenhum equipamento encontrado" message="Cadastre um novo equipamento para começar." />
        @endforelse
    </div>

    {{-- Desktop: tabela --}}
    <div class="hidden md:block overflow-x-auto rounded-md border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Patrimônio</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Tipo</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Marca / Modelo</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Status</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Usuário</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500 tabular-nums">Garantia</th>
                    <th scope="col" class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-stone-500">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($equipamentos as $equipamento)
                    <tr class="hover:bg-stone-50">
                        <td class="px-4 py-3"><span class="inline-block whitespace-nowrap rounded-sm border border-amber-500/40 bg-amber-50 px-1.5 py-0.5 font-mono text-xs text-stone-900">{{ $equipamento->patrimonio }}</span></td>
                        <td class="px-4 py-3">{{ $equipamento->tipo?->nome ?? '—' }}</td>
                        <td class="px-4 py-3 min-w-0 max-w-xs truncate">{{ $equipamento->marca }} {{ $equipamento->modelo }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <x-status-badge :status="$equipamento->status" :cores="[
                                'disponivel' => 'bg-green-100 text-green-700',
                                'em_uso'     => 'bg-brand-100 text-brand-700',
                                'manutencao' => 'bg-yellow-100 text-yellow-700',
                                'aguardando_avaliacao' => 'bg-amber-100 text-amber-800',
                                'descartado' => 'bg-red-100 text-red-700',
                            ]" :labels="[
                                'disponivel' => 'Disponível',
                                'em_uso'     => 'Em uso',
                                'manutencao' => 'Manutenção',
                                'aguardando_avaliacao' => 'Aguardando avaliação',
                                'descartado' => 'Descartado',
                            ]" />
                        </td>
                        <td class="px-4 py-3">{{ $equipamento->usuario?->name ?? '—' }}</td>
                        <td class="px-4 py-3 tabular-nums">
                            @if ($equipamento->garantia_ate)
                                <span class="{{ $equipamento->garantia_ate->isPast() ? 'text-red-600 font-medium' : 'text-stone-700' }}">
                                    {{ $equipamento->garantia_ate->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-stone-500">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                @can('update', $equipamento)
                                    <x-icon-button label="Editar {{ $equipamento->patrimonio }}" color="brand">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </x-icon-button>
                                    <a href="{{ route('equipamentos.edit', $equipamento) }}" wire:navigate class="sr-only">Editar</a>
                                @endcan
                                @can('delete', $equipamento)
                                    <button wire:click="deletar({{ $equipamento->id }})"
                                            wire:confirm="Confirma a remoção do equipamento {{ $equipamento->patrimonio }}?"
                                            wire:loading.attr="disabled"
                                            class="inline-flex items-center justify-center rounded-md p-2 text-red-600 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-1 disabled:cursor-wait disabled:opacity-50"
                                            aria-label="Remover {{ $equipamento->patrimonio }}">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                    <span wire:loading wire:target="deletar({{ $equipamento->id }})" class="sr-only">Removendo…</span>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-stone-500">Nenhum equipamento encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginação --}}
    <div class="mt-4">
        {{ $equipamentos->links() }}
    </div>

</div>
