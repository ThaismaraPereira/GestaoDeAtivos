<div>
<x-page-header title="Desligamentos" description="Acompanhe os processos de desligamento." />

@if (session('sucesso'))
    <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
@endif

{{-- Info de sigilo --}}
<div class="mb-6 rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-3 text-sm text-indigo-700">
    Sigilo automático (RF21): você só vê os processos em que é gestor solicitante, autoridade ou o responsável designado — o colaborador desligado nunca vê o próprio processo.
</div>

{{-- Contagem --}}
<p class="mb-3 text-sm text-slate-500">{{ $desligamentos->total() }} processo(s) encontrado(s)</p>

{{-- Mobile: cards --}}
<div class="md:hidden space-y-3">
    @forelse ($desligamentos as $desligamento)
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="font-medium text-sm text-slate-800">{{ $desligamento->colaborador->name }}</p>
                    <p class="text-xs text-slate-500 capitalize">
                        @if ($desligamento->motivoVisivelPara(auth()->user()))
                            {{ str_replace('_', ' ', $desligamento->motivo) }}
                        @else
                            <span class="text-slate-500 normal-case">Sigiloso</span>
                        @endif
                    </p>
                    <p class="text-xs text-slate-500 tabular-nums">{{ $desligamento->data_desligamento->format('d/m/Y') }}</p>
                </div>
                <div class="flex flex-col items-end gap-1">
                    <x-status-badge :status="$desligamento->status" :cores="[
                        'pendente'  => 'bg-amber-100 text-amber-700',
                        'aprovado'  => 'bg-indigo-100 text-indigo-700',
                        'executado' => 'bg-green-100 text-green-700',
                        'cancelado' => 'bg-red-100 text-red-700',
                    ]" />
                    @if ($desligamento->status === 'aprovado' && $desligamento->acesso_bloqueado_em)
                        <p class="text-xs text-slate-500">Agendado: {{ $desligamento->acesso_bloqueado_em->format('d/m/Y H:i') }}</p>
                    @endif
                </div>
            </div>
            <div class="mt-3 flex flex-wrap items-center gap-x-2 gap-y-1">
                @can('view', $desligamento)
                    <a href="{{ route('desligamentos.show', $desligamento) }}" wire:navigate class="text-sm font-medium text-slate-600 underline decoration-slate-300 underline-offset-2 hover:text-slate-800 hover:decoration-slate-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Detalhes</a>
                @endcan
                @can('aprovar', $desligamento)
                    <button wire:click="abrirModal({{ $desligamento->id }}, 'aprovar')" class="text-sm font-medium text-green-600 underline decoration-green-300 underline-offset-2 hover:text-green-800 hover:decoration-green-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Aprovar</button>
                @endcan
                @can('agendarRevogacao', $desligamento)
                    <button wire:click="abrirModal({{ $desligamento->id }}, 'agendar')" class="text-sm font-medium text-indigo-600 underline decoration-indigo-300 underline-offset-2 hover:text-indigo-800 hover:decoration-indigo-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Agendar revogação</button>
                @endcan
                @can('executar', $desligamento)
                    <button wire:click="executar({{ $desligamento->id }})"
                            wire:confirm="Confirma a revogação de todos os acessos deste colaborador agora? A conta será desativada e os equipamentos enviados para avaliação."
                            class="text-sm font-medium text-orange-600 underline decoration-orange-300 underline-offset-2 hover:text-orange-800 hover:decoration-orange-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Executar agora</button>
                @endcan
                @can('cancelar', $desligamento)
                    <button wire:click="abrirModal({{ $desligamento->id }}, 'cancelar')" class="text-sm font-medium text-red-600 underline decoration-red-300 underline-offset-2 hover:text-red-800 hover:decoration-red-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Cancelar</button>
                @endcan
            </div>
        </div>
    @empty
        <x-empty-state title="Nenhum desligamento encontrado" message="Inicie um processo de desligamento a partir de uma vaga." />
    @endforelse
</div>

<div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50">
            <tr>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Colaborador</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Motivo</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Data</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($desligamentos as $desligamento)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $desligamento->colaborador->name }}</td>
                    <td class="px-4 py-3 capitalize">
                        @if ($desligamento->motivoVisivelPara(auth()->user()))
                            {{ str_replace('_', ' ', $desligamento->motivo) }}
                        @else
                            <span class="text-slate-500 normal-case">Sigiloso</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 tabular-nums">{{ $desligamento->data_desligamento->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">
                        <x-status-badge :status="$desligamento->status" :cores="[
                            'pendente'  => 'bg-amber-100 text-amber-700',
                            'aprovado'  => 'bg-indigo-100 text-indigo-700',
                            'executado' => 'bg-green-100 text-green-700',
                            'cancelado' => 'bg-red-100 text-red-700',
                        ]" />
                        @if ($desligamento->status === 'aprovado' && $desligamento->acesso_bloqueado_em)
                            <p class="mt-1 text-xs text-slate-500">Agendado: {{ $desligamento->acesso_bloqueado_em->format('d/m/Y H:i') }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            @can('view', $desligamento)
                                <a href="{{ route('desligamentos.show', $desligamento) }}" wire:navigate class="text-sm font-medium text-slate-600 underline decoration-slate-300 underline-offset-2 hover:text-slate-800 hover:decoration-slate-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Detalhes</a>
                            @endcan
                            @can('aprovar', $desligamento)
                                <button wire:click="abrirModal({{ $desligamento->id }}, 'aprovar')" class="text-sm font-medium text-green-600 underline decoration-green-300 underline-offset-2 hover:text-green-800 hover:decoration-green-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Aprovar</button>
                            @endcan
                            @can('agendarRevogacao', $desligamento)
                                <button wire:click="abrirModal({{ $desligamento->id }}, 'agendar')" class="text-sm font-medium text-indigo-600 underline decoration-indigo-300 underline-offset-2 hover:text-indigo-800 hover:decoration-indigo-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Agendar revogação</button>
                            @endcan
                            @can('executar', $desligamento)
                                <button wire:click="executar({{ $desligamento->id }})"
                                        wire:confirm="Confirma a revogação de todos os acessos deste colaborador agora? A conta será desativada e os equipamentos enviados para avaliação."
                                        class="text-sm font-medium text-orange-600 underline decoration-orange-300 underline-offset-2 hover:text-orange-800 hover:decoration-orange-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Executar agora</button>
                            @endcan
                            @can('cancelar', $desligamento)
                                <button wire:click="abrirModal({{ $desligamento->id }}, 'cancelar')" class="text-sm font-medium text-red-600 underline decoration-red-300 underline-offset-2 hover:text-red-800 hover:decoration-red-500 focus:outline-none focus-visible:rounded focus-visible:ring-2 focus-visible:ring-indigo-500">Cancelar</button>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <x-empty-state title="Nenhum desligamento encontrado" message="Inicie um processo de desligamento a partir de uma vaga." />
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $desligamentos->links() }}
</div>

{{-- Modal de decisão (aprovar/cancelar exigem justificativa; agendar exige data/hora) --}}
<x-modal name="acao-desligamento" maxWidth="md">
    <div class="p-6">
        <h2 class="text-lg font-semibold text-slate-900">
            @switch($acaoAtual)
                @case('aprovar') Aprovar desligamento @break
                @case('cancelar') Cancelar desligamento @break
                @case('agendar') Agendar revogação de acessos @break
            @endswitch
        </h2>

        <div class="mt-4 space-y-4">
            @if (in_array($acaoAtual, ['aprovar', 'cancelar']))
                <div>
                    <label for="desl-justificativa" class="mb-1.5 block text-sm font-medium text-slate-700">Justificativa *</label>
                    <textarea wire:model="justificativa" id="desl-justificativa" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30"></textarea>
                    @error('justificativa') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>
            @endif

            @if ($acaoAtual === 'agendar')
                <div>
                    <label for="desl-data" class="mb-1.5 block text-sm font-medium text-slate-700">Data e hora da revogação *</label>
                    <input wire:model="dataHoraRevogacao" id="desl-data" type="datetime-local" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
                    @error('dataHoraRevogacao') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    <p class="mt-1.5 text-xs text-slate-500">O sistema revoga os acessos e devolve os equipamentos automaticamente nesse horário, sem alertar o colaborador.</p>
                </div>
            @endif
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <button type="button" x-on:click="$dispatch('close-modal', 'acao-desligamento')" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">Cancelar</button>
            <button type="button" wire:click="confirmarAcao" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Confirmar</button>
        </div>
    </div>
</x-modal>
</div>
