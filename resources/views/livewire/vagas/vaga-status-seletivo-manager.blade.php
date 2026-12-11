<div>
<x-page-header title="Etapas Seletivas" description="Etapas intermediárias do processo seletivo, cadastráveis pelo RH (RF19)." />

@if (session('sucesso'))
    <div role="status" aria-live="polite" class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
@endif

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <x-card title="{{ $editando ? 'Editar Etapa' : 'Nova Etapa' }}" class="lg:col-span-1">
        <form wire:submit="salvar" class="space-y-4">
            <div>
                <label for="etapa-nome" class="mb-1.5 block text-sm font-medium text-stone-700">Nome *</label>
                <input wire:model="nome" type="text" id="etapa-nome" placeholder="ex: entrevista_tecnica"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('nome') border-red-400 @enderror" />
                @error('nome') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="etapa-ordem" class="mb-1.5 block text-sm font-medium text-stone-700">Ordem *</label>
                <input wire:model="ordem" type="number" id="etapa-ordem" min="0"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('ordem') border-red-400 @enderror" />
                @error('ordem') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2">
                <input wire:model="automatico" type="checkbox" id="etapa-auto" class="rounded border-stone-300 text-brand-600 focus:ring-brand-500/40" />
                <label for="etapa-auto" class="text-sm text-stone-700">Transição automática pelo sistema</label>
            </div>

            <div class="flex items-center gap-2">
                <input wire:model="ativo" type="checkbox" id="etapa-ativo" class="rounded border-stone-300 text-brand-600 focus:ring-brand-500/40" />
                <label for="etapa-ativo" class="text-sm text-stone-700">Ativa</label>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800">
                    {{ $editando ? 'Atualizar' : 'Cadastrar' }}
                </button>
                @if ($editando)
                    <button type="button" wire:click="cancelar" class="rounded-md border border-stone-300 px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
                        Cancelar
                    </button>
                @endif
            </div>
        </form>
    </x-card>

    <x-card class="lg:col-span-2 !p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Ordem</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Nome</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Automática</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Status</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-stone-500">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($etapas as $etapa)
                        <tr class="hover:bg-stone-50">
                            <td class="px-4 py-3 text-stone-500 tabular-nums">{{ $etapa->ordem }}</td>
                            <td class="px-4 py-3">{{ str_replace('_', ' ', ucfirst($etapa->nome)) }}</td>
                            <td class="px-4 py-3 text-stone-500">{{ $etapa->automatico ? 'Sim' : 'Não' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $etapa->ativo ? 'bg-green-100 text-green-700' : 'bg-stone-100 text-stone-500' }}">
                                    {{ $etapa->ativo ? 'Ativa' : 'Inativa' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <button wire:click="editar({{ $etapa->id }})" class="font-medium text-brand-600 hover:text-brand-800">Editar</button>
                                    <button wire:click="deletar({{ $etapa->id }})"
                                            wire:confirm="Confirma a remoção da etapa {{ $etapa->nome }}?"
                                            class="font-medium text-red-600 hover:text-red-800">Remover</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-stone-500">Nenhuma etapa cadastrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
</div>
