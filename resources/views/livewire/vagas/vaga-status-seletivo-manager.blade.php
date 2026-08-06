<div>
    @if (session('sucesso'))
        <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
    @endif

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Etapas Seletivas</h1>
            <p class="text-sm text-slate-500">Etapas intermediárias do processo seletivo, cadastráveis pelo RH (RF19).</p>
        </div>
        <a href="{{ route('vagas.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-700">← Voltar para Vagas</a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-1">
            <form wire:submit="salvar" class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-semibold text-slate-700">{{ $editando ? 'Editar Etapa' : 'Nova Etapa' }}</h2>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Nome *</label>
                    <input wire:model="nome" type="text" placeholder="ex: entrevista_tecnica"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('nome') border-red-400 @enderror" />
                    @error('nome') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Ordem *</label>
                    <input wire:model="ordem" type="number" min="0"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('ordem') border-red-400 @enderror" />
                    @error('ordem') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-2">
                    <input wire:model="automatico" type="checkbox" id="automatico" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/40" />
                    <label for="automatico" class="text-sm text-slate-700">Transição automática pelo sistema</label>
                </div>

                <div class="flex items-center gap-2">
                    <input wire:model="ativo" type="checkbox" id="ativo" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/40" />
                    <label for="ativo" class="text-sm text-slate-700">Ativa</label>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                        {{ $editando ? 'Atualizar' : 'Cadastrar' }}
                    </button>
                    @if ($editando)
                        <button type="button" wire:click="cancelar" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <div class="lg:col-span-2">
            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Ordem</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nome</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Automática</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($etapas as $etapa)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-500">{{ $etapa->ordem }}</td>
                                <td class="px-4 py-3">{{ str_replace('_', ' ', ucfirst($etapa->nome)) }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $etapa->automatico ? 'Sim' : 'Não' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $etapa->ativo ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $etapa->ativo ? 'Ativa' : 'Inativa' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <button wire:click="editar({{ $etapa->id }})" class="font-medium text-indigo-600 hover:text-indigo-800">Editar</button>
                                        <button wire:click="deletar({{ $etapa->id }})"
                                                wire:confirm="Confirma a remoção da etapa {{ $etapa->nome }}?"
                                                class="font-medium text-red-600 hover:text-red-800">Remover</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Nenhuma etapa cadastrada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
