<div>
    {{-- Flash --}}
    @if (session('sucesso'))
        <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
    @endif

    {{-- Cabeçalho --}}
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Equipamentos</h1>
        @can('create', App\Models\Equipamento::class)
            <a href="{{ route('equipamentos.create') }}" wire:navigate
               class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                + Novo Equipamento
            </a>
        @endcan
    </div>

    {{-- Filtros --}}
    <div class="mb-4 flex flex-wrap gap-3">
        <input wire:model.live.debounce.300ms="search" type="text"
               placeholder="Buscar por patrimônio, marca ou modelo..."
               class="w-72 rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />

        <select wire:model.live="filterStatus"
                class="rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            <option value="">Todos os status</option>
            <option value="disponivel">Disponível</option>
            <option value="em_uso">Em uso</option>
            <option value="manutencao">Manutenção</option>
            <option value="aguardando_avaliacao">Aguardando avaliação</option>
            <option value="descartado">Descartado</option>
        </select>

        <select wire:model.live="filterTipo"
                class="rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            <option value="">Todos os tipos</option>
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
            @endforeach
        </select>
    </div>

    {{-- Tabela --}}
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Patrimônio</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Tipo</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Marca / Modelo</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Usuário</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Garantia</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($equipamentos as $equipamento)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono text-xs">{{ $equipamento->patrimonio }}</td>
                        <td class="px-4 py-3">{{ $equipamento->tipo?->nome ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $equipamento->marca }} {{ $equipamento->modelo }}</td>
                        <td class="px-4 py-3">
                            <x-status-badge :status="$equipamento->status" :cores="[
                                'disponivel' => 'bg-green-100 text-green-700',
                                'em_uso'     => 'bg-indigo-100 text-indigo-700',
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
                        <td class="px-4 py-3">
                            @if ($equipamento->garantia_ate)
                                <span class="{{ $equipamento->garantia_ate->isPast() ? 'text-red-600 font-medium' : 'text-slate-700' }}">
                                    {{ $equipamento->garantia_ate->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-slate-500">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                @can('update', $equipamento)
                                    <a href="{{ route('equipamentos.edit', $equipamento) }}" wire:navigate
                                       class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                @endcan
                                @can('delete', $equipamento)
                                    <button wire:click="deletar({{ $equipamento->id }})"
                                            wire:confirm="Confirma a remoção do equipamento {{ $equipamento->patrimonio }}?"
                                            class="font-medium text-red-600 hover:text-red-800">Remover</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">Nenhum equipamento encontrado.</td>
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