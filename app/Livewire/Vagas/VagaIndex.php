<?php

namespace App\Livewire\Vagas;

use App\Models\User;
use App\Models\Vaga;
use App\Models\VagaMovimentacao;
use App\Services\AuditLogService;
use App\Services\VagaFlowService;
use App\Support\Roles;
use Livewire\Component;
use Livewire\WithPagination;

class VagaIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';

    protected $queryString = ['search', 'filterStatus'];

    // Estado do modal único de ação (RF06/RF07/RF08/RF09/RF10) — evita
    // repetir um modal por tipo de decisão (DRY).
    public ?int $vagaEmAcaoId = null;
    public string $acaoAtual = '';
    public string $justificativa = '';
    public string $adendo = '';
    public string $prazoDias = '';
    public string $custoEstimado = '';
    public string $observacaoTi = '';
    public string $previsaoInicio = '';
    public string $novaData = '';

    // Estado do modal RF18 (gerenciar envolvidos da última movimentação).
    public ?int $movimentacaoEnvolvidosId = null;
    public array $envolvidosSelecionados = [];
    public array $candidatosEnvolvidos = [];

    public function mount(): void
    {
        $this->authorize('viewAny', Vaga::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function enviarParaAprovacao(int $id): void
    {
        $vaga = Vaga::findOrFail($id);
        $this->authorize('enviarParaAprovacao', $vaga);

        VagaFlowService::enviarParaAprovacao($vaga, auth()->user());
        session()->flash('sucesso', 'Vaga enviada para aprovação.');
    }

    /** RF06: aprovação direta, sem adendo — segue pro TI. */
    public function aprovar(int $id): void
    {
        $vaga = Vaga::findOrFail($id);
        $this->authorize('decidirAprovacao', $vaga);

        VagaFlowService::aprovar($vaga, auth()->user());
        session()->flash('sucesso', 'Vaga aprovada e encaminhada ao TI.');
    }

    /** RF06: gestor reconhece o adendo da aprovação condicionada e a vaga segue pro TI. */
    public function reconhecerAdendo(int $id): void
    {
        $vaga = Vaga::findOrFail($id);
        $this->authorize('reconhecerAdendo', $vaga);

        VagaFlowService::reconhecerAdendo($vaga, auth()->user());
        session()->flash('sucesso', 'Adendo reconhecido — vaga encaminhada ao TI.');
    }

    /** RF08: TI confirma disponibilidade imediata de equipamentos e acessos. */
    public function confirmarDisponibilidadeTi(int $id): void
    {
        $vaga = Vaga::findOrFail($id);
        $this->authorize('informarDisponibilidadeTi', $vaga);

        VagaFlowService::confirmarDisponivel($vaga, auth()->user());
        session()->flash('sucesso', 'Disponibilidade confirmada — vaga em divulgação.');
    }

    /** RF14: RH confirma que recebeu a documentação do candidato aprovado. */
    public function confirmarDocumentacao(int $id): void
    {
        $vaga = Vaga::findOrFail($id);
        $this->authorize('confirmarDocumentacao', $vaga);

        VagaFlowService::confirmarDocumentacao($vaga, auth()->user());
        session()->flash('sucesso', 'Documentação confirmada — vaga aguardando agendamento do exame.');
    }

    /** RF17: RH confirma o início do colaborador — vaga preenchida. */
    public function confirmarInicio(int $id): void
    {
        $vaga = Vaga::findOrFail($id);
        $this->authorize('confirmarInicio', $vaga);

        VagaFlowService::confirmarInicio($vaga, auth()->user());
        session()->flash('sucesso', 'Início confirmado — vaga preenchida.');
    }

    /** RF18: RH abre o modal de destinatários da última movimentação da vaga. */
    public function abrirGerenciarEnvolvidos(int $vagaId): void
    {
        $vaga = Vaga::findOrFail($vagaId);
        $this->authorize('gerenciarEnvolvidos', $vaga);

        $movimentacao = $vaga->ultimaMovimentacao();

        if (! $movimentacao) {
            session()->flash('erro', 'Esta vaga ainda não possui movimentações para notificar.');
            return;
        }

        $this->movimentacaoEnvolvidosId = $movimentacao->id;
        $this->envolvidosSelecionados = $movimentacao->envolvidos()->pluck('usuario_id')->all();
        $this->candidatosEnvolvidos = User::role(Roles::MODULO_VAGAS)->orderBy('name')->pluck('name', 'id')->all();

        $this->dispatch('open-modal', 'envolvidos-vaga');
    }

    /** RF18: RH confirma a lista ajustada de destinatários da movimentação. */
    public function salvarEnvolvidos(): void
    {
        $movimentacao = VagaMovimentacao::findOrFail($this->movimentacaoEnvolvidosId);
        $this->authorize('gerenciarEnvolvidos', $movimentacao->vaga);

        VagaFlowService::ajustarEnvolvidos($movimentacao, $this->envolvidosSelecionados);

        $this->dispatch('close-modal', 'envolvidos-vaga');
        $this->reset(['movimentacaoEnvolvidosId', 'envolvidosSelecionados', 'candidatosEnvolvidos']);
        session()->flash('sucesso', 'Destinatários da notificação atualizados.');
    }

    // --- Ações que precisam de texto (justificativa/adendo/prazo/custo) ---
    // Abrem o modal único; a confirmação de fato roda em confirmarAcao().

    public function abrirModal(int $id, string $acao): void
    {
        $this->reset(['justificativa', 'adendo', 'prazoDias', 'custoEstimado', 'observacaoTi', 'previsaoInicio', 'novaData']);
        $this->vagaEmAcaoId = $id;
        $this->acaoAtual = $acao;
        $this->dispatch('open-modal', 'acao-vaga');
    }

    public function confirmarAcao(): void
    {
        $vaga = Vaga::findOrFail($this->vagaEmAcaoId);
        $usuario = auth()->user();

        match ($this->acaoAtual) {
            'aprovar_adendo' => $this->executarAprovarComAdendo($vaga, $usuario),
            'reprovar' => $this->executarReprovar($vaga, $usuario),
            'vetar' => $this->executarVetar($vaga, $usuario),
            'ti_prazo' => $this->executarTiSoPrazo($vaga, $usuario),
            'ti_custo' => $this->executarTiCustoPrazo($vaga, $usuario),
            'custo_aprovar' => $this->executarAprovarCusto($vaga, $usuario),
            'custo_reprovar' => $this->executarReprovarCusto($vaga, $usuario),
            'registrar_exame' => $this->executarRegistrarExame($vaga, $usuario),
            'reagendar_inicio' => $this->executarReagendarInicio($vaga, $usuario),
            default => null,
        };

        $this->dispatch('close-modal', 'acao-vaga');
        $this->reset(['vagaEmAcaoId', 'acaoAtual', 'justificativa', 'adendo', 'prazoDias', 'custoEstimado', 'observacaoTi', 'previsaoInicio', 'novaData']);
    }

    private function executarAprovarComAdendo(Vaga $vaga, $usuario): void
    {
        $this->authorize('decidirAprovacao', $vaga);
        $this->validate(['adendo' => 'required|string|max:2000']);

        VagaFlowService::aprovarComAdendo($vaga, $usuario, $this->adendo);
        session()->flash('sucesso', 'Vaga aprovada com adendo — aguardando reconhecimento do gestor.');
    }

    private function executarReprovar(Vaga $vaga, $usuario): void
    {
        $this->authorize('decidirAprovacao', $vaga);
        $this->validate(['justificativa' => 'required|string|max:2000']);

        VagaFlowService::reprovar($vaga, $usuario, $this->justificativa);
        session()->flash('sucesso', 'Vaga reprovada.');
    }

    private function executarVetar(Vaga $vaga, $usuario): void
    {
        $this->authorize('vetar', $vaga);
        $this->validate(['justificativa' => 'required|string|max:2000']);

        VagaFlowService::vetar($vaga, $usuario, $this->justificativa);
        session()->flash('sucesso', 'Vaga encerrada pela Autoridade.');
    }

    private function executarTiSoPrazo(Vaga $vaga, $usuario): void
    {
        $this->authorize('informarDisponibilidadeTi', $vaga);
        $this->validate(['prazoDias' => 'required|integer|min:1|max:365', 'observacaoTi' => 'nullable|string|max:2000']);

        VagaFlowService::informarIndisponivelSoPrazo($vaga, $usuario, (int) $this->prazoDias, $this->observacaoTi ?: null);
        session()->flash('sucesso', 'Prazo informado — recursos aguardando disponibilização.');
    }

    private function executarTiCustoPrazo(Vaga $vaga, $usuario): void
    {
        $this->authorize('informarDisponibilidadeTi', $vaga);
        $this->validate([
            'prazoDias' => 'required|integer|min:1|max:365',
            'custoEstimado' => 'required|numeric|min:0|max:99999999.99',
            'observacaoTi' => 'nullable|string|max:2000',
        ]);

        VagaFlowService::informarIndisponivelCustoPrazo($vaga, $usuario, (int) $this->prazoDias, (float) $this->custoEstimado, $this->observacaoTi ?: null);
        session()->flash('sucesso', 'Custo e prazo informados — aguardando aprovação de custo.');
    }

    private function executarAprovarCusto(Vaga $vaga, $usuario): void
    {
        $this->authorize('decidirCusto', $vaga);

        VagaFlowService::aprovarCusto($vaga, $usuario);
        session()->flash('sucesso', 'Custo aprovado.');
    }

    private function executarReprovarCusto(Vaga $vaga, $usuario): void
    {
        $this->authorize('decidirCusto', $vaga);
        $this->validate(['justificativa' => 'required|string|max:2000']);

        VagaFlowService::reprovarCusto($vaga, $usuario, $this->justificativa);
        session()->flash('sucesso', 'Custo reprovado — vaga cancelada.');
    }

    /** RF15: RH confirma o agendamento do exame admissional e registra a previsão de início. */
    private function executarRegistrarExame(Vaga $vaga, $usuario): void
    {
        $this->authorize('registrarExame', $vaga);
        $this->validate(['previsaoInicio' => 'required|date|after_or_equal:today']);

        VagaFlowService::registrarExameEPrevisao($vaga, $usuario, $this->previsaoInicio);
        session()->flash('sucesso', 'Exame agendado — previsão de início registrada.');
    }

    /** RF16: RH reagenda a data de início informando justificativa. */
    private function executarReagendarInicio(Vaga $vaga, $usuario): void
    {
        $this->authorize('reagendarInicio', $vaga);
        $this->validate([
            'novaData' => 'required|date|after_or_equal:today',
            'justificativa' => 'required|string|max:2000',
        ]);

        VagaFlowService::reagendarInicio($vaga, $usuario, $this->novaData, $this->justificativa);
        session()->flash('sucesso', 'Início reagendado.');
    }

    public function deletar(int $id): void
    {
        $vaga = Vaga::findOrFail($id);
        $this->authorize('delete', $vaga);

        AuditLogService::excluir($vaga);
        session()->flash('sucesso', 'Vaga removida com sucesso.');
    }

    public function render()
    {
        $vagas = Vaga::query()
            ->withCount('candidaturas')
            ->when($this->search, fn ($q) => $q->where('titulo', 'like', "%{$this->search}%"))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->orderByDesc('created_at')
            ->paginate(15);

        $user = auth()->user();
        $temAcoes = $user->hasAnyRole([
            Roles::GESTOR, Roles::APROVADOR, Roles::RH_PRINCIPAL,
            Roles::RH_SECUNDARIO, Roles::AUTORIDADE, Roles::ADMIN_TI,
        ]);

        return view('livewire.vagas.vaga-index', compact('vagas', 'temAcoes'))
            ->layout('layouts.app', ['title' => 'Vagas']);
    }
}
