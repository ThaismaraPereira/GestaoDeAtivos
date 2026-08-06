<div>
    @if (session('sucesso'))
        <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
    @endif

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Licenças</h1>
        @can('create', App\Models\Licenca::class)
            <a href="{{ route('licencas.create') }}" wire:navigate
               class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                + Nova Licença
            </a>
        @endcan
    </div>

    <div class="mb-4">
        <input wire:model.live.debounce.300ms="search" type="text"
               placeholder="Buscar por software ou fornecedor..."
               class="w-72 rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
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
                        <td class="px-4 py-3">
                            {{ $licenca->quantidade_em_uso }} / {{ $licenca->quantidade_total }}
                        </td>
                        <td class="px-4 py-3">{{ $licenca->fornecedor ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($licenca->validade)
                                <span class="{{ $licenca->validade->isPast() ? 'text-red-600 font-medium' : 'text-slate-700' }}">
                                    {{ $licenca->validade->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-slate-500">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                @can('update', $licenca)
                                    <a href="{{ route('licencas.edit', $licenca) }}" wire:navigate class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                @endcan
                                @can('delete', $licenca)
                                    <button wire:click="deletar({{ $licenca->id }})"
                                            wire:confirm="Confirma a remoção da licença {{ $licenca->software }}?"
                                            class="font-medium text-red-600 hover:text-red-800">Remover</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Nenhuma licença encontrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $licencas->links() }}
    </div>
</div>
