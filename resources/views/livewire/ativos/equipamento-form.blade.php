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
                <label for="equipamento-patrimonio" class="mb-1.5 block text-sm font-medium text-slate-700">Patrimônio *</label>
                <input id="equipamento-patrimonio" wire:model="patrimonio" type="text" autocomplete="off" spellcheck="false"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('patrimonio') border-red-400 @enderror" />
                @error('patrimonio') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Tipo --}}
            <div>
                <label for="equipamento-tipo" class="mb-1.5 block text-sm font-medium text-slate-700">Tipo *</label>
                <select id="equipamento-tipo" wire:model="tipo_id"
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
                <label for="equipamento-marca" class="mb-1.5 block text-sm font-medium text-slate-700">Marca *</label>
                <input id="equipamento-marca" wire:model="marca" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('marca') border-red-400 @enderror" />
                @error('marca') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Modelo --}}
            <div>
                <label for="equipamento-modelo" class="mb-1.5 block text-sm font-medium text-slate-700">Modelo *</label>
                <input id="equipamento-modelo" wire:model="modelo" type="text"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('modelo') border-red-400 @enderror" />
                @error('modelo') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Nº Série --}}
            <div>
                <label for="equipamento-serie" class="mb-1.5 block text-sm font-medium text-slate-700">Número de Série</label>
                <input id="equipamento-serie" wire:model="numero_serie" type="text" autocomplete="off" spellcheck="false"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>

            {{-- Status --}}
            <div>
                <label for="equipamento-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status *</label>
                <select wire:model="status" id="equipamento-status"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <option value="disponivel">Disponível</option>
                    <option value="em_uso">Em uso</option>
                    <option value="manutencao">Manutenção</option>
                    <option value="aguardando_avaliacao">Aguardando avaliação</option>
                    <option value="descartado">Descartado</option>
                </select>
            </div>

            {{-- Usuário --}}
            <div>
                <label for="equipamento-usuario" class="mb-1.5 block text-sm font-medium text-slate-700">Usuário responsável</label>
                <select id="equipamento-usuario" wire:model="usuario_id"
                    class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                    <option value="">— Nenhum —</option>
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Data de Aquisição --}}
            <div>
                <label for="equipamento-aquisicao" class="mb-1.5 block text-sm font-medium text-slate-700">Data de Aquisição *</label>
                <input id="equipamento-aquisicao" wire:model="data_aquisicao" type="date"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('data_aquisicao') border-red-400 @enderror" />
                @error('data_aquisicao') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Valor --}}
            <div>
                <label for="equipamento-valor" class="mb-1.5 block text-sm font-medium text-slate-700">Valor de Aquisição (R$)</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm text-slate-500" aria-hidden="true">R$</span>
                    <input id="equipamento-valor" wire:model="valor_aquisicao" type="number" step="0.01" min="0" inputmode="decimal"
                        class="w-full rounded-lg border border-slate-300 pl-10 pr-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                </div>
            </div>

            {{-- Garantia --}}
            <div>
                <label for="equipamento-garantia" class="mb-1.5 block text-sm font-medium text-slate-700">Garantia até</label>
                <input id="equipamento-garantia" wire:model="garantia_ate" type="date"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
            </div>
        </div>

        {{-- Observações --}}
        <div>
            <label for="equipamento-observacoes" class="mb-1.5 block text-sm font-medium text-slate-700">Observações</label>
            <textarea id="equipamento-observacoes" wire:model="observacoes" rows="3"
                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
        </div>

        {{-- Botões --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('equipamentos.index') }}" wire:navigate
                class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Cancelar</a>
            <button type="submit"
                class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2"
                wire:loading.attr="disabled" wire:target="salvar"
                wire:loading.class="opacity-75 cursor-wait">
                <span wire:loading.remove wire:target="salvar">{{ $this->equipamento?->exists ? 'Atualizar' : 'Cadastrar' }}</span>
                <span wire:loading wire:target="salvar">Salvando…</span>
            </button>
        </div>
    </form>

    {{-- Objetivo específico (b): avaliação de devolução (equipamento veio do desligamento) --}}
    @if ($this->equipamento?->exists && $this->equipamento->status === 'aguardando_avaliacao')
        <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-semibold text-slate-900">Avaliação de devolução</h2>
            <p class="mt-1 text-sm text-slate-500">
                O equipamento foi devolvido no desligamento. Compare com o histórico ao lado para separar
                desgaste natural de mau uso.
            </p>

            <div class="mt-5 grid grid-cols-1 gap-6 lg:grid-cols-2">
                @can('update', $this->equipamento)
                    <form wire:submit="avaliarDevolucao" class="space-y-3 rounded-lg border border-amber-200 bg-amber-50 p-4">
                        <div>
                            <label for="avaliacao-estado" class="mb-1.5 block text-xs font-medium text-slate-700">Estado *</label>
                            <select id="avaliacao-estado" wire:model.live="avaliacaoEstado"
                                class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                                <option value="sem_dano">Sem dano</option>
                                <option value="dano_leve">Dano leve</option>
                                <option value="dano_moderado">Dano moderado</option>
                                <option value="dano_grave">Dano grave</option>
                            </select>
                        </div>

                        <div>
                            <label for="avaliacao-causa" class="mb-1.5 block text-xs font-medium text-slate-700">Causa provável *</label>
                            <select id="avaliacao-causa" wire:model.live="avaliacaoCausa"
                                class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                                <option value="desgaste_natural">Desgaste natural</option>
                                <option value="mau_uso">Mau uso</option>
                                <option value="indeterminada">Indeterminada</option>
                            </select>
                        </div>

                        <div>
                            <label for="avaliacao-custo" class="mb-1.5 block text-xs font-medium text-slate-700">Custo estimado (R$)</label>
                            <input id="avaliacao-custo" wire:model="avaliacaoCusto" type="number" step="0.01" min="0"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                        </div>

                        <div class="flex items-start gap-2">
                            <input id="avaliacao-cobrar" wire:model="avaliacaoCobrar" type="checkbox"
                                @disabled($avaliacaoCausa !== 'mau_uso')
                                class="mt-0.5 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 disabled:opacity-50" />
                            <div>
                                <label for="avaliacao-cobrar" class="text-xs font-medium text-slate-700">Cobrar do colaborador</label>
                                <p class="text-xs text-slate-500">Só permitido quando a causa é mau uso.</p>
                            </div>
                        </div>
                        @error('avaliacaoCobrar') <p class="text-xs font-medium text-red-600">{{ $message }}</p> @enderror

                        <div>
                            <label for="avaliacao-descricao" class="mb-1.5 block text-xs font-medium text-slate-700">Descrição *</label>
                            <textarea id="avaliacao-descricao" wire:model="avaliacaoDescricao" rows="3"
                                placeholder="Descreva o estado em que o equipamento foi devolvido..."
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('avaliacaoDescricao') border-red-400 @enderror"></textarea>
                            @error('avaliacaoDescricao') <p class="text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="rounded-lg bg-white p-3 text-xs text-slate-600 ring-1 ring-inset ring-slate-200">
                            Colaborador avaliado (último da atribuição):
                            <span class="font-medium text-slate-800">{{ $colaboradorAvaliado?->name ?? '—' }}</span>
                        </div>

                        @error('avaliacaoEstado') <p class="text-xs font-medium text-red-600">{{ $message }}</p> @enderror

                        <button type="submit" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-700">
                            Registrar avaliação
                        </button>
                    </form>
                @endcan

                <div>
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Manutenções e danos anteriores</h3>
                    <div class="mt-3 space-y-3">
                        @forelse ($manutencoes as $registro)
                            <div class="rounded-lg border border-slate-200 p-3 text-sm">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-slate-800">{{ str_replace('_', ' ', ucfirst($registro->tipo)) }}</span>
                                    <span class="text-xs text-slate-500">{{ $registro->data_ocorrencia->format('d/m/Y') }}</span>
                                </div>
                                <p class="mt-1 text-slate-600">{{ $registro->descricao }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Registrado por {{ $registro->responsavel?->name ?? '—' }}
                                    @if ($registro->gravidade_dano) · Gravidade: {{ ucfirst($registro->gravidade_dano) }} @endif
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Nenhum dano registrado antes — indício de desgaste natural.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Objetivo específico (b): histórico de uso por colaborador --}}
    @if ($this->equipamento?->exists)
        <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Histórico de uso</h2>
                <span class="text-sm text-slate-500">Total: <span class="font-semibold text-slate-800">{{ $tempoTotalUsoDias }} dia(s)</span></span>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Colaborador</th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Início</th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Fim</th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Duração</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($atribuicoes as $atribuicao)
                            <tr>
                                <td class="px-3 py-2 text-slate-700">{{ $atribuicao->usuario?->name ?? '—' }}</td>
                                <td class="px-3 py-2 text-slate-600">{{ $atribuicao->inicio->format('d/m/Y H:i') }}</td>
                                <td class="px-3 py-2">
                                    @if ($atribuicao->emUso())
                                        <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-700">em uso</span>
                                    @else
                                        <span class="text-slate-600">{{ $atribuicao->fim->format('d/m/Y H:i') }}</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-slate-600">{{ $atribuicao->duracaoFormatada() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-4 text-center text-slate-500">Nenhum uso registrado ainda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- RF01: histórico de manutenções e avaliação de danos (só existe pra equipamento já cadastrado) --}}
    @if ($this->equipamento?->exists)
        <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="text-lg font-semibold text-slate-900">Manutenções e avaliação de danos</h2>

            @can('update', $this->equipamento)
                @if ($this->equipamento->status === 'manutencao')
                    <form wire:submit="concluirManutencao" class="mt-4 space-y-3 rounded-lg border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-medium text-amber-800">Equipamento em manutenção.</p>
                        <label for="conclusao-descricao" class="mb-1.5 block text-xs font-medium text-slate-700">O que foi feito *</label>
                        <textarea id="conclusao-descricao" wire:model="conclusaoDescricao" rows="2" placeholder="Descreva o que foi feito para concluir a manutenção..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('conclusaoDescricao') border-red-400 @enderror"></textarea>
                        @error('conclusaoDescricao') <p class="text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        <button type="submit" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-700">
                            Concluir manutenção
                        </button>
                    </form>
                @elseif ($this->equipamento->status !== 'aguardando_avaliacao')
                    <form wire:submit="registrarManutencao" class="mt-4 grid grid-cols-1 gap-3 rounded-lg border border-slate-200 p-4 sm:grid-cols-2">
                        <div>
                            <label for="manutencao-tipo" class="mb-1.5 block text-xs font-medium text-slate-700">Tipo *</label>
                            <select id="manutencao-tipo" wire:model.live="manutencaoTipo" class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                                <option value="manutencao_preventiva">Manutenção preventiva</option>
                                <option value="manutencao_corretiva">Manutenção corretiva</option>
                                <option value="avaliacao_dano">Avaliação de dano</option>
                            </select>
                        </div>
                        <div>
                            <label for="manutencao-data" class="mb-1.5 block text-xs font-medium text-slate-700">Data da ocorrência *</label>
                            <input id="manutencao-data" wire:model="manutencaoData" type="date" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('manutencaoData') border-red-400 @enderror" />
                            @error('manutencaoData') <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                        </div>

                        @if ($manutencaoTipo === 'avaliacao_dano')
                            <div>
                                <label for="manutencao-gravidade" class="mb-1.5 block text-xs font-medium text-slate-700">Gravidade do dano</label>
                                <select id="manutencao-gravidade" wire:model="manutencaoGravidade" class="w-full rounded-lg border border-slate-300 pl-3 pr-10 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
                                    <option value="">— Selecione —</option>
                                    <option value="leve">Leve</option>
                                    <option value="moderado">Moderado</option>
                                    <option value="grave">Grave</option>
                                </select>
                            </div>
                        @endif

                        <div>
                            <label for="manutencao-custo" class="mb-1.5 block text-xs font-medium text-slate-700">Custo (R$)</label>
                            <input id="manutencao-custo" wire:model="manutencaoCusto" type="number" step="0.01" min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                        </div>

                        <div class="sm:col-span-2">
                            <label for="manutencao-descricao" class="mb-1.5 block text-xs font-medium text-slate-700">Descrição *</label>
                            <textarea id="manutencao-descricao" wire:model="manutencaoDescricao" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 @error('manutencaoDescricao') border-red-400 @enderror"></textarea>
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
                            @if ($registro->causa) · Causa: {{ str_replace('_', ' ', $registro->causa) }} @endif
                            @if ($registro->colaborador_avaliado_id) · Colaborador: {{ $registro->colaboradorAvaliado?->name ?? '—' }} @endif
                            @if ($registro->cobrar_colaborador) · <span class="font-medium text-red-600">Cobrar do colaborador</span> @endif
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