<div class="mx-auto max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-stone-900">{{ $titulo }}</h1>
        <a href="{{ route('licencas.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-stone-500 hover:text-stone-700">← Voltar</a>
    </div>

    <form wire:submit="salvar" class="space-y-6 rounded-md border border-stone-200 bg-white p-6 sm:p-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="licenca-software" class="mb-1.5 block text-sm font-medium text-stone-700">Software *</label>
                <input wire:model="software" id="licenca-software" type="text"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('software') border-red-400 @enderror" />
                @error('software') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="licenca-versao" class="mb-1.5 block text-sm font-medium text-stone-700">Versão</label>
                <input wire:model="versao" id="licenca-versao" type="text"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
            </div>

            <div>
                <label for="licenca-tipo" class="mb-1.5 block text-sm font-medium text-stone-700">Tipo *</label>
                <select wire:model="tipo" id="licenca-tipo"
                    class="w-full rounded-md border border-stone-300 pl-3 pr-10 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                    <option value="perpetua">Perpétua</option>
                    <option value="assinatura">Assinatura</option>
                    <option value="por_usuario">Por usuário</option>
                    <option value="por_dispositivo">Por dispositivo</option>
                </select>
            </div>

            <div>
                <label for="licenca-chave" class="mb-1.5 block text-sm font-medium text-stone-700">Chave de Ativação</label>
                <input wire:model="chave" id="licenca-chave" type="text"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
            </div>

            <div>
                <label for="licenca-qtd-total" class="mb-1.5 block text-sm font-medium text-stone-700">Quantidade Total *</label>
                <input wire:model="quantidade_total" id="licenca-qtd-total" type="number" min="1"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('quantidade_total') border-red-400 @enderror" />
                @error('quantidade_total') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="licenca-qtd-uso" class="mb-1.5 block text-sm font-medium text-stone-700">Quantidade em Uso *</label>
                <input wire:model="quantidade_em_uso" id="licenca-qtd-uso" type="number" min="0"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40 @error('quantidade_em_uso') border-red-400 @enderror" />
                @error('quantidade_em_uso') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="licenca-fornecedor" class="mb-1.5 block text-sm font-medium text-stone-700">Fornecedor</label>
                <input wire:model="fornecedor" id="licenca-fornecedor" type="text"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
            </div>

            <div>
                <label for="licenca-valor" class="mb-1.5 block text-sm font-medium text-stone-700">Valor (R$)</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-stone-500" aria-hidden="true">R$</span>
                    <input wire:model="valor" id="licenca-valor" type="number" step="0.01" min="0" inputmode="decimal"
                        class="w-full rounded-md border border-stone-300 pl-10 pr-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
                </div>
            </div>

            <div>
                <label for="licenca-data-aquisicao" class="mb-1.5 block text-sm font-medium text-stone-700">Data de Aquisição</label>
                <input wire:model="data_aquisicao" id="licenca-data-aquisicao" type="date"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
            </div>

            <div>
                <label for="licenca-validade" class="mb-1.5 block text-sm font-medium text-stone-700">Validade</label>
                <input wire:model="validade" id="licenca-validade" type="date"
                    class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40" />
            </div>
        </div>

        <div>
            <label for="licenca-observacoes" class="mb-1.5 block text-sm font-medium text-stone-700">Observações</label>
            <textarea wire:model="observacoes" id="licenca-observacoes" rows="3"
                class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40"></textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('licencas.index') }}" wire:navigate
               class="rounded-md border border-stone-300 px-4 py-2.5 text-sm font-medium text-stone-700 transition hover:bg-stone-50">Cancelar</a>
            <button type="submit" class="rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-1" wire:loading.attr="disabled" wire:target="salvar" wire:loading.class="opacity-75 cursor-wait">
                <span wire:loading.remove wire:target="salvar">{{ $this->licenca?->exists ? 'Atualizar' : 'Cadastrar' }}</span>
                <span wire:loading wire:target="salvar">Salvando…</span>
            </button>
        </div>
    </form>

    @if ($this->licenca?->exists)
        @can('update', $this->licenca)
        {{-- Seção Atribuições --}}
        <div class="mt-8 rounded-md border border-stone-200 bg-white p-6 sm:p-8">
            <h2 class="text-lg font-semibold text-stone-900">Atribuições</h2>
            <p class="mt-1 text-sm text-stone-500">
                Uso: <span class="font-mono tabular-nums">{{ $this->licenca->quantidade_em_uso }} de {{ $this->licenca->quantidade_total }}</span> assento(s) · <span class="font-mono tabular-nums">{{ $this->licenca->atribuicoesAtivas()->count() }}</span> atribuído(s) a equipamento/usuário
                @if ($this->licenca->isExpirada())
                    <span class="text-red-600 font-medium">— licença vencida</span>
                @endif
            </p>

            {{-- Lista de atribuições ativas --}}
            @php $ativas = $this->licenca->atribuicoes()->whereNull('liberada_em')->get(); @endphp
            @if ($ativas->isNotEmpty())
                <div class="mt-4 divide-y divide-stone-100">
                    @foreach ($ativas as $atribuicao)
                        <div class="flex items-center justify-between py-3">
                            <div class="text-sm text-stone-700">
                                @if ($atribuicao->equipamento_id)
                                    <span class="font-mono">{{ $atribuicao->equipamento->patrimonio ?? 'Equipamento #'.$atribuicao->equipamento_id }}</span>
                                    @if ($atribuicao->usuario_id)
                                        <span class="text-stone-500">— {{ $atribuicao->usuario->name ?? 'Usuário #'.$atribuicao->usuario_id }}</span>
                                    @endif
                                @elseif ($atribuicao->usuario_id)
                                    {{ $atribuicao->usuario->name ?? 'Usuário #'.$atribuicao->usuario_id }}
                                @endif
                                <span class="text-xs text-stone-400 ml-2">{{ $atribuicao->atribuida_em->format('d/m/Y H:i') }}</span>
                            </div>
                            <button type="button" wire:click="liberar({{ $atribuicao->id }})" wire:confirm="Liberar esta atribuição?" class="text-sm font-medium text-red-600 hover:text-red-800">Liberar</button>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-3 text-sm text-stone-500">Nenhuma atribuição ativa.</p>
            @endif

            {{-- Formulário de nova atribuição --}}
            @if (!$this->licenca->isExpirada() && $ativas->count() < $this->licenca->quantidade_total)
                <form wire:submit="atribuir" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1 min-w-0">
                        <label for="atr-equip" class="mb-1.5 block text-xs font-medium text-stone-600">Equipamento</label>
                        <select wire:model="atribuir_equipamento_id" id="atr-equip"
                                class="w-full rounded-md border border-stone-300 pl-3 pr-10 py-2 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                            <option value="">— selecionar —</option>
                            @foreach ($equipamentos as $eq)
                                <option value="{{ $eq->id }}">{{ $eq->patrimonio }} ({{ $eq->marca }} {{ $eq->modelo }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1 min-w-0">
                        <label for="atr-user" class="mb-1.5 block text-xs font-medium text-stone-600">Usuário</label>
                        <select wire:model="atribuir_usuario_id" id="atr-user"
                                class="w-full rounded-md border border-stone-300 pl-3 pr-10 py-2 text-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-amber-400/40">
                            <option value="">— selecionar —</option>
                            @foreach ($usuarios as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-800">Atribuir</button>
                </form>
                @error('atribuir_equipamento_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                @error('atribuir_usuario_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            @endif
        </div>
        @endcan
    @endif
</div>
