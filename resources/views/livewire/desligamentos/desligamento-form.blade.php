<div class="mx-auto max-w-2xl">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $titulo }}</h1>
        <a href="{{ route('desligamentos.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-700">← Voltar</a>
    </div>

    @if ($desligamento)
        {{-- Visualização — o fluxo de mudança de status é feito na listagem --}}
        <div class="space-y-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div>
                <p class="text-sm text-slate-500">Colaborador</p>
                <p class="text-base font-medium text-slate-800">{{ $desligamento->colaborador->name }}</p>
            </div>

            @if ($this->podeVerMotivo())
                <div>
                    <p class="text-sm text-slate-500">Motivo</p>
                    <p class="text-base text-slate-800 capitalize">{{ str_replace('_', ' ', $desligamento->motivo) }}</p>
                </div>
                @if ($desligamento->motivo_detalhe)
                    <div>
                        <p class="text-sm text-slate-500">Detalhes</p>
                        <p class="text-base text-slate-800">{{ $desligamento->motivo_detalhe }}</p>
                    </div>
                @endif
            @else
                <div>
                    <p class="text-sm text-slate-500">Motivo</p>
                    <p class="text-base text-slate-500">Sigiloso — visível apenas para os perfis autorizados deste processo.</p>
                </div>
            @endif

            <div>
                <p class="text-sm text-slate-500">Data do Desligamento</p>
                <p class="text-base text-slate-800 tabular-nums">{{ $desligamento->data_desligamento->format('d/m/Y') }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Status</p>
                <p class="text-base font-medium text-slate-800 capitalize">{{ $desligamento->status }}</p>
            </div>

            @if ($desligamento->rh_designado_id || $desligamento->ti_designado_id)
                <div class="rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    Conflito de interesse identificado — este processo foi roteado para um responsável alternativo.
                    @if ($desligamento->rhDesignado)
                        <br>RH designado: {{ $desligamento->rhDesignado->name }}
                    @endif
                    @if ($desligamento->tiDesignado)
                        <br>TI designado: {{ $desligamento->tiDesignado->name }}
                    @endif
                </div>
            @endif
        </div>
    @else
        {{-- Criação --}}
        <form wire:submit="salvar" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div>
                <label for="desl-colaborador" class="mb-1.5 block text-sm font-medium text-slate-700">Colaborador *</label>
                <select wire:model="colaborador_id" id="desl-colaborador"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('colaborador_id') border-red-400 @enderror">
                    <option value="">— Selecione —</option>
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                    @endforeach
                </select>
                @error('colaborador_id') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="desl-motivo" class="mb-1.5 block text-sm font-medium text-slate-700">Motivo *</label>
                <select wire:model="motivo" id="desl-motivo"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <option value="demissao">Demissão</option>
                    <option value="pedido_demissao">Pedido de demissão</option>
                    <option value="fim_contrato">Fim de contrato</option>
                    <option value="aposentadoria">Aposentadoria</option>
                    <option value="outro">Outro</option>
                </select>
            </div>

            <div>
                <label for="desl-detalhe" class="mb-1.5 block text-sm font-medium text-slate-700">Detalhes (confidencial)</label>
                <textarea wire:model="motivo_detalhe" id="desl-detalhe" rows="3"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
                <p class="mt-1 text-xs text-slate-500">Sigilo é configurado automaticamente pelo sistema (RF21).</p>
            </div>

            <div>
                <label for="desl-data" class="mb-1.5 block text-sm font-medium text-slate-700">Data do Desligamento *</label>
                <input wire:model="data_desligamento" id="desl-data" type="date"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('data_desligamento') border-red-400 @enderror" />
                @error('data_desligamento') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('desligamentos.index') }}" wire:navigate
                   class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Cancelar</a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                    Iniciar Processo
                </button>
            </div>
        </form>
    @endif
</div>
