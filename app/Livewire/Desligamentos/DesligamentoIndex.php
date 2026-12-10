<?php

namespace App\Livewire\Desligamentos;

use App\Models\Desligamento;
use App\Services\DesligamentoFlowService;
use Livewire\Component;
use Livewire\WithPagination;

class DesligamentoIndex extends Component
{
    use WithPagination;

    // Modal único de decisão (aprovar/cancelar/agendar) — mesmo padrão DRY
    // já usado no módulo de Vagas.
    public ?int $desligamentoEmAcaoId = null;
    public string $acaoAtual = '';
    public string $justificativa = '';
    public string $dataHoraRevogacao = '';

    public function mount(): void
    {
        $this->authorize('viewAny', Desligamento::class);
    }

    public function abrirModal(int $id, string $acao): void
    {
        $this->reset(['justificativa', 'dataHoraRevogacao']);
        $this->desligamentoEmAcaoId = $id;
        $this->acaoAtual = $acao;
        $this->dispatch('open-modal', 'acao-desligamento');
    }

    public function confirmarAcao(): void
    {
        $desligamento = Desligamento::findOrFail($this->desligamentoEmAcaoId);
        $usuario = auth()->user();

        match ($this->acaoAtual) {
            'aprovar' => $this->executarAprovar($desligamento, $usuario),
            'cancelar' => $this->executarCancelar($desligamento, $usuario),
            'agendar' => $this->executarAgendar($desligamento, $usuario),
            default => null,
        };

        $this->dispatch('close-modal', 'acao-desligamento');
        $this->reset(['desligamentoEmAcaoId', 'acaoAtual', 'justificativa', 'dataHoraRevogacao']);
    }

    private function executarAprovar(Desligamento $desligamento, $usuario): void
    {
        $this->authorize('aprovar', $desligamento);
        $this->validate(['justificativa' => 'required|string|max:2000']);

        DesligamentoFlowService::aprovar($desligamento, $usuario, $this->justificativa);
        session()->flash('sucesso', 'Desligamento aprovado.');
    }

    private function executarCancelar(Desligamento $desligamento, $usuario): void
    {
        $this->authorize('cancelar', $desligamento);
        $this->validate(['justificativa' => 'required|string|max:2000']);

        DesligamentoFlowService::cancelar($desligamento, $usuario, $this->justificativa);
        session()->flash('sucesso', 'Processo de desligamento cancelado.');
    }

    /** RF22: TI (ou o backup designado em caso de conflito) executa a revogação de acessos agora. */
    public function executar(int $id): void
    {
        $desligamento = Desligamento::findOrFail($id);
        $this->authorize('executar', $desligamento);

        DesligamentoFlowService::executar($desligamento, auth()->user());
        session()->flash('sucesso', 'Acessos revogados. Conta do colaborador desativada e equipamentos enviados para avaliação.');
    }

    /** RF24: TI agenda a revogação pra uma data/hora futura — execução automática via scheduler. */
    private function executarAgendar(Desligamento $desligamento, $usuario): void
    {
        $this->authorize('agendarRevogacao', $desligamento);
        $this->validate(['dataHoraRevogacao' => 'required|date|after:now']);

        DesligamentoFlowService::agendarRevogacao($desligamento, $usuario, $this->dataHoraRevogacao);
        session()->flash('sucesso', 'Revogação de acessos agendada.');
    }

    public function render()
    {
        $user = auth()->user();

        $desligamentos = Desligamento::query()
            ->visivelPara($user)
            ->with(['colaborador', 'gestorSolicitante', 'rhDesignado', 'tiDesignado'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('livewire.desligamentos.desligamento-index', compact('desligamentos'))
            ->layout('layouts.app', ['title' => 'Desligamentos']);
    }
}
