<div>
<x-page-header title="Vagas" description="Gerencie as vagas e o fluxo de recrutamento.">
    <x-slot name="action">
        @can('create', App\Models\Vaga::class)
            <a href="{{ route('vagas.create') }}" wire:navigate
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                + Nova Vaga
            </a>
        @endcan
    </x-slot>
</x-page-header>

@if (session('sucesso'))
    <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
@endif
@if (session('erro'))
    <div role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">{{ session('erro') }}</div>
@endif

{{-- Filtros --}}
<div class="mb-4 flex flex-col md:flex-row md:items-end gap-3">
    <div class="flex-1 min-w-0">
        <label for="vaga-busca" class="mb-1.5 block text-sm font-medium text-slate-700">Buscar</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400" aria-hidden="true">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input wire:model.live.debounce.300ms="search" id="vaga-busca" type="text"
                   placeholder="Buscar por título…"
                   class="w-full rounded-lg border border-slate-300 pl-9 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
        </div>
    </div>
    <div>
        <label for="vaga-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
        <select wire:model.live="filterStatus" id="vaga-status"
                class="w-56 rounded-lg border border-slate-300 pl-3 pr-10 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            <option value="">Todos os status</option>
            <option value="rascunho">Rascunho</option>
            <option value="aguardando_aprovacao">Aguardando aprovação</option>
            <option value="aprovada_com_adendo">Aprovada com adendo</option>
            <option value="reprovada">Reprovada</option>
            <option value="encerrada_autoridade">Encerrada pela Autoridade</option>
            <option value="aguardando_ti">Aguardando TI</option>
            <option value="aguardando_custo">Aguardando aprovação de custo</option>
            <option value="aguardando_recursos">Aguardando recursos</option>
            <option value="em_divulgacao">Em divulgação</option>
            <option value="em_selecao">Em seleção</option>
            <option value="aguardando_documentacao">Aguardando documentação</option>
            <option value="agendando_exame">Agendando exame admissional</option>
            <option value="aguardando_inicio">Aguardando início</option>
            <option value="inicio_reagendado">Início reagendado</option>
            <option value="preenchida">Preenchida</option>
            <option value="cancelada">Cancelada</option>
        </select>
    </div>
</div>

{{-- Contagem --}}
<p class="mb-3 text-sm text-slate-500">{{ $vagas->total() }} vaga(s) encontrada(s)</p>
    {{-- Mobile: cards --}}
    <div class="md:hidden space-y-3">
        @forelse ($vagas as $vaga)
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium text-sm text-slate-800">{{ $vaga->titulo }}</p>
                        <p class="text-xs text-slate-500">{{ $vaga->departamento }}</p>
                        <a href="{{ route('vagas.candidaturas', $vaga) }}" wire:navigate class="mt-1 inline-block font-medium text-indigo-600 hover:text-indigo-800 text-sm">
                            {{ $vaga->candidaturas_count }} candidato(s)
                        </a>
                    </div>
                    <x-status-badge :status="$vaga->status" :cores="[
                        'rascunho'                 => 'bg-slate-100 text-slate-600',
                        'aguardando_aprovacao'     => 'bg-amber-100 text-amber-700',
                        'aprovada_com_adendo'      => 'bg-amber-100 text-amber-700',
                        'reprovada'                => 'bg-red-100 text-red-700',
                        'encerrada_autoridade'     => 'bg-red-100 text-red-700',
                        'aguardando_ti'            => 'bg-indigo-100 text-indigo-700',
                        'aguardando_custo'         => 'bg-amber-100 text-amber-700',
                        'aguardando_recursos'      => 'bg-amber-100 text-amber-700',
                        'em_divulgacao'            => 'bg-green-100 text-green-700',
                        'em_selecao'               => 'bg-green-100 text-green-700',
                        'aguardando_documentacao'  => 'bg-indigo-100 text-indigo-700',
                        'agendando_exame'          => 'bg-indigo-100 text-indigo-700',
                        'aguardando_inicio'        => 'bg-indigo-100 text-indigo-700',
                        'inicio_reagendado'        => 'bg-amber-100 text-amber-700',
                        'preenchida'               => 'bg-slate-200 text-slate-600',
                        'cancelada'                => 'bg-red-100 text-red-700',
                    ]" :labels="[
                        'rascunho'                 => 'Rascunho',
                        'aguardando_aprovacao'     => 'Aguardando aprovação',
                        'aprovada_com_adendo'      => 'Aprovada com adendo',
                        'reprovada'                => 'Reprovada',
                        'encerrada_autoridade'     => 'Encerrada pela Autoridade',
                        'aguardando_ti'            => 'Aguardando TI',
                        'aguardando_custo'         => 'Aguardando aprov. de custo',
                        'aguardando_recursos'      => 'Aguardando recursos',
                        'em_divulgacao'            => 'Em divulgação',
                        'em_selecao'               => 'Em seleção',
                        'aguardando_documentacao'  => 'Aguardando documentação',
                        'agendando_exame'          => 'Agendando exame',
                        'aguardando_inicio'        => 'Aguardando início',
                        'inicio_reagendado'        => 'Início reagendado',
                        'preenchida'               => 'Preenchida',
                        'cancelada'                => 'Cancelada',
                    ]" />
                </div>
                <div class="mt-3 flex flex-wrap items-center gap-1.5">
                    @can('enviarParaAprovacao', $vaga)
                        <button wire:click="enviarParaAprovacao({{ $vaga->id }})" class="font-medium text-indigo-600 hover:text-indigo-800">Enviar p/ aprovação</button>
                    @endcan

                    @can('decidirAprovacao', $vaga)
                        <button wire:click="aprovar({{ $vaga->id }})" class="font-medium text-green-600 hover:text-green-800">Aprovar</button>
                        <button wire:click="abrirModal({{ $vaga->id }}, 'aprovar_adendo')" class="font-medium text-amber-600 hover:text-amber-800">Aprovar c/ adendo</button>
                        <button wire:click="abrirModal({{ $vaga->id }}, 'reprovar')" class="font-medium text-red-600 hover:text-red-800">Reprovar</button>
                    @endcan

                    @can('reconhecerAdendo', $vaga)
                        <button wire:click="reconhecerAdendo({{ $vaga->id }})" class="font-medium text-indigo-600 hover:text-indigo-800">Reconhecer adendo</button>
                    @endcan

                    @can('informarDisponibilidadeTi', $vaga)
                        <button wire:click="confirmarDisponibilidadeTi({{ $vaga->id }})" class="font-medium text-green-600 hover:text-green-800">TI: disponível</button>
                        <button wire:click="abrirModal({{ $vaga->id }}, 'ti_prazo')" class="font-medium text-amber-600 hover:text-amber-800">TI: só prazo</button>
                        <button wire:click="abrirModal({{ $vaga->id }}, 'ti_custo')" class="font-medium text-amber-600 hover:text-amber-800">TI: custo+prazo</button>
                    @endcan

                    @can('decidirCusto', $vaga)
                        <button wire:click="abrirModal({{ $vaga->id }}, 'custo_aprovar')" class="font-medium text-green-600 hover:text-green-800">Aprovar custo</button>
                        <button wire:click="abrirModal({{ $vaga->id }}, 'custo_reprovar')" class="font-medium text-red-600 hover:text-red-800">Reprovar custo</button>
                    @endcan

                    @can('confirmarDocumentacao', $vaga)
                        <button wire:click="confirmarDocumentacao({{ $vaga->id }})" class="font-medium text-green-600 hover:text-green-800">Confirmar documentação</button>
                    @endcan

                    @can('registrarExame', $vaga)
                        <button wire:click="abrirModal({{ $vaga->id }}, 'registrar_exame')" class="font-medium text-indigo-600 hover:text-indigo-800">Agendar exame</button>
                    @endcan

                    @can('confirmarInicio', $vaga)
                        <button wire:click="confirmarInicio({{ $vaga->id }})" class="font-medium text-green-600 hover:text-green-800">Confirmar início</button>
                        <button wire:click="abrirModal({{ $vaga->id }}, 'reagendar_inicio')" class="font-medium text-amber-600 hover:text-amber-800">Reagendar início</button>
                    @endcan

                    @can('vetar', $vaga)
                        <button wire:click="abrirModal({{ $vaga->id }}, 'vetar')" class="font-medium text-red-600 hover:text-red-800">Vetar/Encerrar</button>
                    @endcan

                    @can('gerenciarEnvolvidos', $vaga)
                        <button wire:click="abrirGerenciarEnvolvidos({{ $vaga->id }})" class="font-medium text-slate-600 hover:text-slate-800">Gerenciar envolvidos</button>
                    @endcan

                    @can('update', $vaga)
                        <a href="{{ route('vagas.edit', $vaga) }}" wire:navigate class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                    @endcan
                    @can('delete', $vaga)
                        <button wire:click="deletar({{ $vaga->id }})" wire:confirm="Confirma a remoção desta vaga?" class="font-medium text-red-600 hover:text-red-800">Remover</button>
                    @endcan
                </div>
            </div>
        @empty
            @php $acaoVagaMobile = ''; @endphp
            @can('create', App\Models\Vaga::class)
                @php $acaoVagaMobile = '<a href=\"'.route('vagas.create').'\" wire:navigate class=\"inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2\">+ Nova Vaga</a>'; @endphp
            @endcan
            <x-empty-state title="Nenhuma vaga encontrada" message="Abra uma nova vaga para começar." :action="$acaoVagaMobile" />
        @endforelse
    </div>

    <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Título</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Departamento</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Candidaturas</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($vagas as $vaga)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $vaga->titulo }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $vaga->departamento }}</td>
                        <td class="px-4 py-3">
                            <x-status-badge :status="$vaga->status" :cores="[
                                'rascunho'                 => 'bg-slate-100 text-slate-600',
                                'aguardando_aprovacao'     => 'bg-amber-100 text-amber-700',
                                'aprovada_com_adendo'      => 'bg-amber-100 text-amber-700',
                                'reprovada'                => 'bg-red-100 text-red-700',
                                'encerrada_autoridade'     => 'bg-red-100 text-red-700',
                                'aguardando_ti'            => 'bg-indigo-100 text-indigo-700',
                                'aguardando_custo'         => 'bg-amber-100 text-amber-700',
                                'aguardando_recursos'      => 'bg-amber-100 text-amber-700',
                                'em_divulgacao'            => 'bg-green-100 text-green-700',
                                'em_selecao'               => 'bg-green-100 text-green-700',
                                'aguardando_documentacao'  => 'bg-indigo-100 text-indigo-700',
                                'agendando_exame'          => 'bg-indigo-100 text-indigo-700',
                                'aguardando_inicio'        => 'bg-indigo-100 text-indigo-700',
                                'inicio_reagendado'        => 'bg-amber-100 text-amber-700',
                                'preenchida'               => 'bg-slate-200 text-slate-600',
                                'cancelada'                => 'bg-red-100 text-red-700',
                            ]" :labels="[
                                'rascunho'                 => 'Rascunho',
                                'aguardando_aprovacao'     => 'Aguardando aprovação',
                                'aprovada_com_adendo'      => 'Aprovada com adendo',
                                'reprovada'                => 'Reprovada',
                                'encerrada_autoridade'     => 'Encerrada pela Autoridade',
                                'aguardando_ti'            => 'Aguardando TI',
                                'aguardando_custo'         => 'Aguardando aprov. de custo',
                                'aguardando_recursos'      => 'Aguardando recursos',
                                'em_divulgacao'            => 'Em divulgação',
                                'em_selecao'               => 'Em seleção',
                                'aguardando_documentacao'  => 'Aguardando documentação',
                                'agendando_exame'          => 'Agendando exame',
                                'aguardando_inicio'        => 'Aguardando início',
                                'inicio_reagendado'        => 'Início reagendado',
                                'preenchida'               => 'Preenchida',
                                'cancelada'                => 'Cancelada',
                            ]" />
                        </td>
                        <td class="px-4 py-3 tabular-nums">
                            <a href="{{ route('vagas.candidaturas', $vaga) }}" wire:navigate class="font-medium text-indigo-600 hover:text-indigo-800">
                                {{ $vaga->candidaturas_count }} candidato(s)
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @can('enviarParaAprovacao', $vaga)
                                    <button wire:click="enviarParaAprovacao({{ $vaga->id }})" class="font-medium text-indigo-600 hover:text-indigo-800">Enviar p/ aprovação</button>
                                @endcan

                                @can('decidirAprovacao', $vaga)
                                    <button wire:click="aprovar({{ $vaga->id }})" class="font-medium text-green-600 hover:text-green-800">Aprovar</button>
                                    <button wire:click="abrirModal({{ $vaga->id }}, 'aprovar_adendo')" class="font-medium text-amber-600 hover:text-amber-800">Aprovar c/ adendo</button>
                                    <button wire:click="abrirModal({{ $vaga->id }}, 'reprovar')" class="font-medium text-red-600 hover:text-red-800">Reprovar</button>
                                @endcan

                                @can('reconhecerAdendo', $vaga)
                                    <button wire:click="reconhecerAdendo({{ $vaga->id }})" class="font-medium text-indigo-600 hover:text-indigo-800">Reconhecer adendo</button>
                                @endcan

                                @can('informarDisponibilidadeTi', $vaga)
                                    <button wire:click="confirmarDisponibilidadeTi({{ $vaga->id }})" class="font-medium text-green-600 hover:text-green-800">TI: disponível</button>
                                    <button wire:click="abrirModal({{ $vaga->id }}, 'ti_prazo')" class="font-medium text-amber-600 hover:text-amber-800">TI: só prazo</button>
                                    <button wire:click="abrirModal({{ $vaga->id }}, 'ti_custo')" class="font-medium text-amber-600 hover:text-amber-800">TI: custo+prazo</button>
                                @endcan

                                @can('decidirCusto', $vaga)
                                    <button wire:click="abrirModal({{ $vaga->id }}, 'custo_aprovar')" class="font-medium text-green-600 hover:text-green-800">Aprovar custo</button>
                                    <button wire:click="abrirModal({{ $vaga->id }}, 'custo_reprovar')" class="font-medium text-red-600 hover:text-red-800">Reprovar custo</button>
                                @endcan

                                @can('confirmarDocumentacao', $vaga)
                                    <button wire:click="confirmarDocumentacao({{ $vaga->id }})" class="font-medium text-green-600 hover:text-green-800">Confirmar documentação</button>
                                @endcan

                                @can('registrarExame', $vaga)
                                    <button wire:click="abrirModal({{ $vaga->id }}, 'registrar_exame')" class="font-medium text-indigo-600 hover:text-indigo-800">Agendar exame</button>
                                @endcan

                                @can('confirmarInicio', $vaga)
                                    <button wire:click="confirmarInicio({{ $vaga->id }})" class="font-medium text-green-600 hover:text-green-800">Confirmar início</button>
                                    <button wire:click="abrirModal({{ $vaga->id }}, 'reagendar_inicio')" class="font-medium text-amber-600 hover:text-amber-800">Reagendar início</button>
                                @endcan

                                @can('vetar', $vaga)
                                    <button wire:click="abrirModal({{ $vaga->id }}, 'vetar')" class="font-medium text-red-600 hover:text-red-800">Vetar/Encerrar</button>
                                @endcan

                                @can('gerenciarEnvolvidos', $vaga)
                                    <button wire:click="abrirGerenciarEnvolvidos({{ $vaga->id }})" class="font-medium text-slate-600 hover:text-slate-800">Gerenciar envolvidos</button>
                                @endcan

                                @can('update', $vaga)
                                    <a href="{{ route('vagas.edit', $vaga) }}" wire:navigate class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                @endcan
                                @can('delete', $vaga)
                                    <button wire:click="deletar({{ $vaga->id }})" wire:confirm="Confirma a remoção desta vaga?" class="font-medium text-red-600 hover:text-red-800">Remover</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            @php $acaoVaga = ''; @endphp
                            @can('create', App\Models\Vaga::class)
                                @php $acaoVaga = '<a href=\"'.route('vagas.create').'\" wire:navigate class=\"inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2\">+ Nova Vaga</a>'; @endphp
                            @endcan
                            <x-empty-state title="Nenhuma vaga encontrada" message="Abra uma nova vaga para começar." :action="$acaoVaga" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $vagas->links() }}
    </div>

    {{-- Modal único de decisão (adendo/reprovação/veto/TI/custo) --}}
    <x-modal name="acao-vaga" maxWidth="md">
        <div class="p-6">
            <h2 class="text-lg font-semibold text-slate-900">
                @switch($acaoAtual)
                    @case('aprovar_adendo') Aprovar com adendo @break
                    @case('reprovar') Reprovar vaga @break
                    @case('vetar') Vetar / encerrar vaga @break
                    @case('ti_prazo') Informar prazo (sem custo) @break
                    @case('ti_custo') Informar custo e prazo @break
                    @case('custo_aprovar') Aprovar custo de aquisição @break
                    @case('custo_reprovar') Reprovar custo de aquisição @break
                    @case('registrar_exame') Agendar exame admissional @break
                    @case('reagendar_inicio') Reagendar início do colaborador @break
                @endswitch
            </h2>

            <div class="mt-4 space-y-4">
                @if (in_array($acaoAtual, ['aprovar_adendo']))
                    <div>
                        <label for="vaga-adendo" class="mb-1.5 block text-sm font-medium text-slate-700">Adendo *</label>
                        <textarea wire:model="adendo" id="vaga-adendo" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
                        @error('adendo') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                @if (in_array($acaoAtual, ['reprovar', 'vetar', 'custo_reprovar', 'reagendar_inicio']))
                    <div>
                        <label for="vaga-justificativa" class="mb-1.5 block text-sm font-medium text-slate-700">Justificativa *</label>
                        <textarea wire:model="justificativa" id="vaga-justificativa" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
                        @error('justificativa') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                @if ($acaoAtual === 'registrar_exame')
                    <div>
                        <label for="vaga-previsao" class="mb-1.5 block text-sm font-medium text-slate-700">Previsão de início *</label>
                        <input wire:model="previsaoInicio" id="vaga-previsao" type="date" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                        @error('previsaoInicio') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                @if ($acaoAtual === 'reagendar_inicio')
                    <div>
                        <label for="vaga-nova-data" class="mb-1.5 block text-sm font-medium text-slate-700">Nova data de início *</label>
                        <input wire:model="novaData" id="vaga-nova-data" type="date" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                        @error('novaData') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                @if (in_array($acaoAtual, ['ti_prazo', 'ti_custo']))
                    <div>
                        <label for="vaga-prazo" class="mb-1.5 block text-sm font-medium text-slate-700">Prazo (dias) *</label>
                        <input wire:model="prazoDias" id="vaga-prazo" type="number" min="1" max="365" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                        @error('prazoDias') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                @if ($acaoAtual === 'ti_custo')
                    <div>
                        <label for="vaga-custo" class="mb-1.5 block text-sm font-medium text-slate-700">Custo estimado (R$) *</label>
                        <input wire:model="custoEstimado" id="vaga-custo" type="number" step="0.01" min="0" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                        @error('custoEstimado') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                @if (in_array($acaoAtual, ['ti_prazo', 'ti_custo']))
                    <div>
                        <label for="vaga-obs-ti" class="mb-1.5 block text-sm font-medium text-slate-700">Observação</label>
                        <textarea wire:model="observacaoTi" id="vaga-obs-ti" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
                    </div>
                @endif

                @if ($acaoAtual === 'custo_aprovar')
                    <p class="text-sm text-slate-500">A vaga segue automaticamente para "Aguardando recursos" (se houver prazo) ou "Em divulgação".</p>
                @endif
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close-modal', 'acao-vaga')" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Cancelar</button>
                <button type="button" wire:click="confirmarAcao" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Confirmar</button>
            </div>
        </div>
    </x-modal>

    {{-- RF18: destinatários das notificações da última movimentação --}}
    <x-modal name="envolvidos-vaga" maxWidth="md">
        <div class="p-6">
            <h2 class="text-lg font-semibold text-slate-900">Gerenciar envolvidos</h2>
            <p class="mt-1 text-sm text-slate-500">Gestor e RH já vêm pré-selecionados. Ajuste quem deve ser notificado desta movimentação.</p>

            <div class="mt-4 max-h-64 space-y-2 overflow-y-auto">
                @foreach ($candidatosEnvolvidos as $id => $nome)
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" wire:model="envolvidosSelecionados" value="{{ $id }}"
                               class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                        {{ $nome }}
                    </label>
                @endforeach

                @if (empty($candidatosEnvolvidos))
                    <p class="text-sm text-slate-500">Nenhum usuário elegível encontrado.</p>
                @endif
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close-modal', 'envolvidos-vaga')" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Cancelar</button>
                <button type="button" wire:click="salvarEnvolvidos" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Salvar</button>
            </div>
        </div>
    </x-modal>
</div>
