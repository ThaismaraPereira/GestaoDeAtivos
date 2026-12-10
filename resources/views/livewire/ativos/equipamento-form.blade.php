<div class="mx-auto max-w-3xl">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ $titulo }}</h1>
        <a href="{{ route('equipamentos.index') }}" wire:navigate class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-700">←
            Voltar</a>
    </div>

    <form wire:submit="salvar" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            {{-- Patrimônio --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Patrimônio *</label>
                <input wire:model="patrimonio" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('patrimonio') border-red-400 @enderror" />
                @error('patrimonio') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Tipo --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Tipo *</label>
                <select wire:model="tipo_id"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('tipo_id') border-red-400 @enderror">
                    <option value="">— Selecione —</option>
                    @foreach ($tipos as $tipo)
                        <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                    @endforeach
                </select>
                @error('tipo_id') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Marca --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Marca *</label>
                <input wire:model="marca" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('marca') border-red-400 @enderror" />
                @error('marca') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Modelo --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Modelo *</label>
                <input wire:model="modelo" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('modelo') border-red-400 @enderror" />
                @error('modelo') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Nº Série --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Número de Série</label>
                <input wire:model="numero_serie" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            {{-- Status --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Status *</label>
                <select wire:model="status"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <option value="disponivel">Disponível</option>
                    <option value="em_uso">Em uso</option>
                    <option value="manutencao">Manutenção</option>
                    <option value="descartado">Descartado</option>
                </select>
            </div>

            {{-- Usuário --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Usuário responsável</label>
                <select wire:model="usuario_id"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <option value="">— Nenhum —</option>
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Data de Aquisição --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Data de Aquisição *</label>
                <input wire:model="data_aquisicao" type="date"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('data_aquisicao') border-red-400 @enderror" />
                @error('data_aquisicao') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Valor --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Valor de Aquisição (R$)</label>
                <input wire:model="valor_aquisicao" type="number" step="0.01" min="0"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            {{-- Garantia --}}
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Garantia até</label>
                <input wire:model="garantia_ate" type="date"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>
        </div>

        {{-- Observações --}}
        <div>
            <label class="mb-1.5 block text-sm font-medium text-slate-700">Observações</label>
            <textarea wire:model="observacoes" rows="3"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
        </div>

        {{-- Botões --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('equipamentos.index') }}" wire:navigate
                class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Cancelar</a>
            <button type="submit"
                class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                {{ $this->equipamento?->exists ? 'Atualizar' : 'Cadastrar' }}
            </button>
        </div>
    </form>

    {{-- RF01: histórico de manutenções e avaliação de danos (só existe pra equipamento já cadastrado) --}}
    @if ($this->equipamento?->exists)
        <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-semibold text-slate-900">Manutenções e avaliação de danos</h2>

            @can('update', $this->equipamento)
                @if ($this->equipamento->status === 'manutencao')
                    <form wire:submit="concluirManutencao" class="mt-4 space-y-3 rounded-lg border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-medium text-amber-800">Equipamento em manutenção.</p>
                        <textarea wire:model="conclusaoDescricao" rows="2" placeholder="Descreva o que foi feito para concluir a manutenção..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('conclusaoDescricao') border-red-400 @enderror"></textarea>
                        @error('conclusaoDescricao') <p class="text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        <button type="submit" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-700">
                            Concluir manutenção
                        </button>
                    </form>
                @else
                    <form wire:submit="registrarManutencao" class="mt-4 grid grid-cols-1 gap-3 rounded-lg border border-slate-200 p-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-700">Tipo *</label>
                            <select wire:model.live="manutencaoTipo" class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                                <option value="manutencao_preventiva">Manutenção preventiva</option>
                                <option value="manutencao_corretiva">Manutenção corretiva</option>
                                <option value="avaliacao_dano">Avaliação de dano</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-700">Data da ocorrência *</label>
                            <input wire:model="manutencaoData" type="date" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('manutencaoData') border-red-400 @enderror" />
                            @error('manutencaoData') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        @if ($manutencaoTipo === 'avaliacao_dano')
                            <div>
                                <label class="mb-1.5 block text-xs font-medium text-slate-700">Gravidade do dano</label>
                                <select wire:model="manutencaoGravidade" class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                                    <option value="">— Selecione —</option>
                                    <option value="leve">Leve</option>
                                    <option value="moderado">Moderado</option>
                                    <option value="grave">Grave</option>
                                </select>
                            </div>
                        @endif

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-slate-700">Custo (R$)</label>
                            <input wire:model="manutencaoCusto" type="number" step="0.01" min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-medium text-slate-700">Descrição *</label>
                            <textarea wire:model="manutencaoDescricao" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('manutencaoDescricao') border-red-400 @enderror"></textarea>
                            @error('manutencaoDescricao') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                                Registrar
                            </button>
                        </div>
                    </form>
                @endif
            @endcan

            <div class="mt-5 space-y-3">
                @forelse ($manutencoes as $registro)
                    <div class="rounded-lg border border-slate-200 p-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-slate-800">
                                {{ str_replace('_', ' ', ucfirst($registro->tipo)) }}
                                @if ($registro->gravidade_dano)
                                    <span class="ml-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">{{ ucfirst($registro->gravidade_dano) }}</span>
                                @endif
                            </span>
                            <span class="text-xs text-slate-500">{{ $registro->data_ocorrencia->format('d/m/Y') }}</span>
                        </div>
                        <p class="mt-1 text-slate-600">{{ $registro->descricao }}</p>
                        <p class="mt-1 text-xs text-slate-500">
                            Registrado por {{ $registro->responsavel?->name ?? '—' }}
                            @if ($registro->custo) · Custo: R$ {{ number_format($registro->custo, 2, ',', '.') }} @endif
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Nenhuma manutenção ou avaliação de dano registrada ainda.</p>
                @endforelse
            </div>
        </div>
    @endif
</div>