<div class="mx-auto max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $titulo }}</h1>
        <a href="{{ route('licencas.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-700">← Voltar</a>
    </div>

    <form wire:submit="salvar" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="licenca-software" class="mb-1.5 block text-sm font-medium text-slate-700">Software *</label>
                <input wire:model="software" id="licenca-software" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('software') border-red-400 @enderror" />
                @error('software') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="licenca-versao" class="mb-1.5 block text-sm font-medium text-slate-700">Versão</label>
                <input wire:model="versao" id="licenca-versao" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            <div>
                <label for="licenca-tipo" class="mb-1.5 block text-sm font-medium text-slate-700">Tipo *</label>
                <select wire:model="tipo" id="licenca-tipo"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <option value="perpetua">Perpétua</option>
                    <option value="assinatura">Assinatura</option>
                    <option value="por_usuario">Por usuário</option>
                    <option value="por_dispositivo">Por dispositivo</option>
                </select>
            </div>

            <div>
                <label for="licenca-chave" class="mb-1.5 block text-sm font-medium text-slate-700">Chave de Ativação</label>
                <input wire:model="chave" id="licenca-chave" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            <div>
                <label for="licenca-qtd-total" class="mb-1.5 block text-sm font-medium text-slate-700">Quantidade Total *</label>
                <input wire:model="quantidade_total" id="licenca-qtd-total" type="number" min="1"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('quantidade_total') border-red-400 @enderror" />
                @error('quantidade_total') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="licenca-qtd-uso" class="mb-1.5 block text-sm font-medium text-slate-700">Quantidade em Uso *</label>
                <input wire:model="quantidade_em_uso" id="licenca-qtd-uso" type="number" min="0"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('quantidade_em_uso') border-red-400 @enderror" />
                @error('quantidade_em_uso') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="licenca-fornecedor" class="mb-1.5 block text-sm font-medium text-slate-700">Fornecedor</label>
                <input wire:model="fornecedor" id="licenca-fornecedor" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            <div>
                <label for="licenca-valor" class="mb-1.5 block text-sm font-medium text-slate-700">Valor (R$)</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-slate-500" aria-hidden="true">R$</span>
                    <input wire:model="valor" id="licenca-valor" type="number" step="0.01" min="0" inputmode="decimal"
                        class="w-full rounded-lg border border-slate-300 pl-10 pr-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                </div>
            </div>

            <div>
                <label for="licenca-data-aquisicao" class="mb-1.5 block text-sm font-medium text-slate-700">Data de Aquisição</label>
                <input wire:model="data_aquisicao" id="licenca-data-aquisicao" type="date"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            <div>
                <label for="licenca-validade" class="mb-1.5 block text-sm font-medium text-slate-700">Validade</label>
                <input wire:model="validade" id="licenca-validade" type="date"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>
        </div>

        <div>
            <label for="licenca-observacoes" class="mb-1.5 block text-sm font-medium text-slate-700">Observações</label>
            <textarea wire:model="observacoes" id="licenca-observacoes" rows="3"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('licencas.index') }}" wire:navigate
               class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Cancelar</a>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2" wire:loading.attr="disabled" wire:target="salvar" wire:loading.class="opacity-75 cursor-wait">
                <span wire:loading.remove wire:target="salvar">{{ $this->licenca?->exists ? 'Atualizar' : 'Cadastrar' }}</span>
                <span wire:loading wire:target="salvar">Salvando…</span>
            </button>
        </div>
    </form>
</div>
