<div>
<x-page-header title="Licenças" description="Gerencie as licenças de software.">
    <x-slot name="action">
        @can('create', App\Models\Licenca::class)
            <a href="{{ route('licencas.create') }}" wire:navigate
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                + Nova Licença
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
        <label for="lic-busca" class="mb-1.5 block text-sm font-medium text-slate-700">Buscar</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400" aria-hidden="true">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input wire:model.live.debounce.300ms="search" id="lic-busca" type="text"
                   placeholder="Buscar por software ou fornecedor…"
                   class="w-full rounded-lg border border-slate-300 pl-9 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
        </div>
    </div>
</div>

{{-- Contagem --}}
<p class="mb-3 text-sm text-slate-500">{{ $licencas->total() }} licença(s) encontrada(s)</p>

    {{-- Mobile: cards --}}
    <div class="md:hidden space-y-3">
        @forelse ($licencas as $licenca)
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium text-sm text-slate-800 truncate">{{ $licenca->software }} @if($licenca->versao) <span class="text-slate-500">v{{ $licenca->versao }}</span> @endif</p>
                        <p class="text-xs text-slate-500 capitalize">{{ str_replace('_', ' ', $licenca->tipo) }} · {{ $licenca->quantidade_em_uso }} / {{ $licenca->quantidade_total }} em uso</p>
                        <p class="text-xs text-slate-500">{{ $licenca->fornecedor ?? '—' }}</p>
                    </div>
                    @if ($licenca->validade)
                        <span class="whitespace-nowrap text-xs tabular-nums {{ $licenca->validade->isPast() ? 'text-red-600 font-medium' : 'text-slate-500' }}">
                            {{ $licenca->validade->format('d/m/Y') }}
                        </span>
                    @else
                        <span class="text-xs text-slate-500">—</span>
                    @endif
                </div>
                <div class="mt-3 flex items-center justify-end gap-1">
                    @can('update', $licenca)
                        <x-icon-button label="Editar {{ $licenca->software }}" color="indigo">
                            <x-icon name="pencil" class="h-4 w-4" />
                        </x-icon-button>
                        <a href="{{ route('licencas.edit', $licenca) }}" wire:navigate class="sr-only">Editar</a>
                    @endcan
                    @can('delete', $licenca)
                        <x-icon-button label="Remover {{ $licenca->software }}" color="red">
                            <x-icon name="trash" class="h-4 w-4" />
                        </x-icon-button>
                        <button wire:click="deletar({{ $licenca->id }})" class="sr-only"
                                wire:confirm="Confirma a remoção da licença {{ $licenca->software }}?">Remover</button>
                    @endcan
                </div>
            </div>
        @empty
            @php $acaoVaziaMobile = ''; @endphp
            @can('create', App\Models\Licenca::class)
                @php $acaoVaziaMobile = '<a href="'.route('licencas.create').'" wire:navigate class=\"inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2\">+ Nova Licença</a>'; @endphp
            @endcan
            <x-empty-state title="Nenhuma licença encontrada" message="Cadastre uma nova licença para começar." :action="$acaoVaziaMobile" />
        @endforelse
    </div>

    <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Software</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tipo</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Uso</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Fornecedor</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Validade</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($licencas as $licenca)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">{{ $licenca->software }} @if($licenca->versao) <span class="text-slate-500">v{{ $licenca->versao }}</span> @endif</td>
                        <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $licenca->tipo) }}</td>
                        <td class="px-4 py-3 tabular-nums">
                            {{ $licenca->quantidade_em_uso }} / {{ $licenca->quantidade_total }}
                        </td>
                        <td class="px-4 py-3">{{ $licenca->fornecedor ?? '—' }}</td>
                        <td class="px-4 py-3 tabular-nums">
                            @if ($licenca->validade)
                                <span class="{{ $licenca->validade->isPast() ? 'text-red-600 font-medium' : 'text-slate-700' }}">
                                    {{ $licenca->validade->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-slate-500">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-1">
                                @can('update', $licenca)
                                    <x-icon-button label="Editar {{ $licenca->software }}" color="indigo">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </x-icon-button>
                                    <a href="{{ route('licencas.edit', $licenca) }}" wire:navigate class="sr-only">Editar</a>
                                @endcan
                                @can('delete', $licenca)
                                    <x-icon-button label="Remover {{ $licenca->software }}" color="red">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </x-icon-button>
                                    <button wire:click="deletar({{ $licenca->id }})" class="sr-only"
                                            wire:confirm="Confirma a remoção da licença {{ $licenca->software }}?">Remover</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            @php $acaoVazia = ''; @endphp
                            @can('create', App\Models\Licenca::class)
                                @php $acaoVazia = '<a href="'.route('licencas.create').'" wire:navigate class=\"inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2\">+ Nova Licença</a>'; @endphp
                            @endcan
                            <x-empty-state title="Nenhuma licença encontrada" message="Cadastre uma nova licença para começar." :action="$acaoVazia" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $licencas->links() }}
    </div>

</div>
