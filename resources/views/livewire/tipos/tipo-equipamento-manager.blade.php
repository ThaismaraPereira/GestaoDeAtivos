<div>
<x-page-header title="Tipos de Equipamento" description="Gerencie os tipos de equipamento cadastrados no sistema." />

@if (session('sucesso'))
    <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
@endif

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <x-card title="{{ $editando ? 'Editar Tipo' : 'Novo Tipo' }}" class="lg:col-span-1">
        <form wire:submit="salvar" class="space-y-4">
            <div>
                <label for="tipo-nome" class="mb-1.5 block text-sm font-medium text-slate-700">Nome *</label>
                <input wire:model="nome" type="text" id="tipo-nome" placeholder="ex: Notebook"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('nome') border-red-400 @enderror" />
                @error('nome') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="tipo-descricao" class="mb-1.5 block text-sm font-medium text-slate-700">Descrição</label>
                <input wire:model="descricao" type="text" id="tipo-descricao"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            <div class="flex items-center gap-2">
                <input wire:model="ativo" type="checkbox" id="tipo-ativo" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/40" />
                <label for="tipo-ativo" class="text-sm text-slate-700">Ativo</label>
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
    </x-card>

    <x-card class="lg:col-span-2 !p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nome</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Descrição</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tipos as $tipo)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $tipo->nome }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $tipo->descricao ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $tipo->ativo ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $tipo->ativo ? 'Ativo' : 'Inativo' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-1">
                                    <x-icon-button label="Editar {{ $tipo->nome }}" color="indigo">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </x-icon-button>
                                    <button wire:click="editar({{ $tipo->id }})" class="sr-only">Editar</button>
                                    <x-icon-button label="Remover {{ $tipo->nome }}" color="red">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </x-icon-button>
                                    <button wire:click="deletar({{ $tipo->id }})"
                                            wire:confirm="Confirma a remoção do tipo {{ $tipo->nome }}?"
                                            class="sr-only">Remover</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">
                            <x-empty-state title="Nenhum tipo cadastrado" message="Cadastre um novo tipo de equipamento para começar." />
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
</div>
