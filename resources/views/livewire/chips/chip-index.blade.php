<div>
    @if (session('sucesso'))
        <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
    @endif

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Chips</h1>
        @can('create', App\Models\Chip::class)
            <a href="{{ route('chips.create') }}" wire:navigate
               class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                + Novo Chip
            </a>
        @endcan
    </div>

    <div class="mb-4 flex flex-wrap gap-3">
        <input wire:model.live.debounce.300ms="search" type="text"
               placeholder="Buscar por número ou operadora..."
               class="w-72 rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />

        <select wire:model.live="filterStatus"
                class="rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            <option value="">Todos os status</option>
            <option value="ativo">Ativo</option>
            <option value="inativo">Inativo</option>
            <option value="suspenso">Suspenso</option>
        </select>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Número</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Operadora</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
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
                        <td class="px-4 py-3">{{ $chip->equipamento?->patrimonio ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $chip->usuario?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                @can('update', $chip)
                                    <a href="{{ route('chips.edit', $chip) }}" wire:navigate class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                @endcan
                                @can('delete', $chip)
                                    <button wire:click="deletar({{ $chip->id }})"
                                            wire:confirm="Confirma a remoção do chip {{ $chip->numero }}?"
                                            class="font-medium text-red-600 hover:text-red-800">Remover</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Nenhum chip encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $chips->links() }}
    </div>
</div>
