<div class="mx-auto max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-stone-900">{{ $titulo }}</h1>
        <a href="{{ route('chips.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-stone-500 hover:text-stone-700">← Voltar</a>
    </div>

    <form wire:submit="salvar" class="space-y-6 rounded-md border border-stone-200 bg-white p-6 sm:p-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="chip-numero" class="mb-1.5 block text-sm font-medium text-stone-700">Número *</label>
                <input wire:model="numero" id="chip-numero" type="text"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('numero') border-red-400 @enderror" />
                @error('numero') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="chip-operadora" class="mb-1.5 block text-sm font-medium text-stone-700">Operadora *</label>
                <input wire:model="operadora" id="chip-operadora" type="text"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('operadora') border-red-400 @enderror" />
                @error('operadora') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="chip-iccid" class="mb-1.5 block text-sm font-medium text-stone-700">ICCID</label>
                <input wire:model="iccid" id="chip-iccid" type="text"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
            </div>

            <div>
                <label for="chip-status" class="mb-1.5 block text-sm font-medium text-stone-700">Status *</label>
                <select wire:model="status" id="chip-status"
                    class="w-full rounded-md border border-stone-300 pl-3 pr-10 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                    <option value="ativo">Ativo</option>
                    <option value="inativo">Inativo</option>
                    <option value="suspenso">Suspenso</option>
                </select>
            </div>

            <div>
                <label for="chip-equipamento" class="mb-1.5 block text-sm font-medium text-stone-700">Equipamento vinculado</label>
                <select wire:model="equipamento_id" id="chip-equipamento"
                    class="w-full rounded-md border border-stone-300 pl-3 pr-10 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                    <option value="">— Nenhum —</option>
                    @foreach ($equipamentos as $equipamento)
                        <option value="{{ $equipamento->id }}">{{ $equipamento->patrimonio }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="chip-usuario" class="mb-1.5 block text-sm font-medium text-stone-700">Usuário responsável</label>
                <select wire:model="usuario_id" id="chip-usuario"
                    class="w-full rounded-md border border-stone-300 pl-3 pr-10 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                    <option value="">— Nenhum —</option>
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="chip-plano" class="mb-1.5 block text-sm font-medium text-stone-700">Plano</label>
                <input wire:model="plano" id="chip-plano" type="text"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
            </div>

            <div>
                <label for="chip-valor-mensal" class="mb-1.5 block text-sm font-medium text-stone-700">Valor Mensal (R$)</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-stone-500" aria-hidden="true">R$</span>
                    <input wire:model="valor_mensal" id="chip-valor-mensal" type="number" step="0.01" min="0" inputmode="decimal"
                        class="w-full rounded-md border border-stone-300 pl-10 pr-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
                </div>
            </div>

            <div>
                <label for="chip-data-ativacao" class="mb-1.5 block text-sm font-medium text-stone-700">Data de Ativação</label>
                <input wire:model="data_ativacao" id="chip-data-ativacao" type="date"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
            </div>
        </div>

        {{-- Fidelidade e cancelamento (objetivo específico c): permite saber o custo de encerrar a linha. --}}
        <fieldset class="rounded-md border border-stone-200 p-4">
            <legend class="px-1 text-sm font-semibold text-stone-700">Fidelidade e cancelamento</legend>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="chip-contrato-inicio" class="mb-1.5 block text-sm font-medium text-stone-700">Início do Contrato</label>
                    <input wire:model="contrato_inicio" id="chip-contrato-inicio" type="date"
                        class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('contrato_inicio') border-red-400 @enderror" />
                    @error('contrato_inicio') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="chip-fidelidade-ate" class="mb-1.5 block text-sm font-medium text-stone-700">Fidelidade até</label>
                    <input wire:model="fidelidade_ate" id="chip-fidelidade-ate" type="date"
                        class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('fidelidade_ate') border-red-400 @enderror" />
                    <p class="mt-1.5 text-xs text-stone-500">Deixe em branco se não houver fidelidade.</p>
                    @error('fidelidade_ate') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="chip-multa" class="mb-1.5 block text-sm font-medium text-stone-700">Multa por Cancelamento (R$)</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-stone-500" aria-hidden="true">R$</span>
                        <input wire:model="multa_cancelamento" id="chip-multa" type="number" step="0.01" min="0" inputmode="decimal"
                            class="w-full rounded-md border border-stone-300 pl-10 pr-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('multa_cancelamento') border-red-400 @enderror" />
                    </div>
                    @error('multa_cancelamento') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </fieldset>

        <div>
            <label for="chip-observacoes" class="mb-1.5 block text-sm font-medium text-stone-700">Observações</label>
            <textarea wire:model="observacoes" id="chip-observacoes" rows="3"
                class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40"></textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('chips.index') }}" wire:navigate
               class="rounded-md border border-stone-300 px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-50">Cancelar</a>
            <button type="submit" class="rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-1" wire:loading.attr="disabled" wire:target="salvar" wire:loading.class="opacity-75 cursor-wait">
                <span wire:loading.remove wire:target="salvar">{{ $this->chip?->exists ? 'Atualizar' : 'Cadastrar' }}</span>
                <span wire:loading wire:target="salvar">Salvando…</span>
            </button>
        </div>
    </form>
</div>
