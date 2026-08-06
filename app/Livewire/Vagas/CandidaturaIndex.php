<?php

namespace App\Livewire\Vagas;

use App\Models\Candidatura;
use App\Models\Vaga;
use App\Models\VagaStatusSeletivo;
use App\Services\AuditLogService;
use App\Services\LgpdAnonimizacaoService;
use App\Services\VagaFlowService;
use Livewire\Component;
use Livewire\WithFileUploads;

class CandidaturaIndex extends Component
{
    use WithFileUploads;

    public Vaga $vaga;

    public string $nome     = '';
    public string $email    = '';
    public string $telefone = '';
    public $curriculo; // arquivo temporário do upload (Livewire)

    /**
     * Estados fixos do sistema (disparam automações do RF11-RF17) mais as
     * etapas seletivas cadastradas pelo RH (RF19) — a lista deixou de ser
     * fixa em código, ver vaga_status_seletivo.
     */
    public array $statusDisponiveis = [];

    public function mount(Vaga $vaga): void
    {
        $this->authorize('view', $vaga);
        $this->vaga = $vaga;

        $etapasSeletivas = VagaStatusSeletivo::where('ativo', true)
            ->orderBy('ordem')
            ->pluck('nome')
            ->all();

        $this->statusDisponiveis = [
            'recebida',
            ...$etapasSeletivas,
            'aprovado', 'reprovado',
            'proposta_enviada', 'proposta_aceita', 'proposta_recusada',
            'desistencia', 'contratado',
        ];
    }

    public function adicionar(): void
    {
        $this->authorize('update', $this->vaga);

        $dados = $this->validate([
            'nome'      => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'telefone'  => 'nullable|string|max:20',
            'curriculo' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // 5MB
        ]);

        // Currículo fica em disco privado — só é acessível via download
        // autorizado (CandidaturaPolicy), nunca por URL pública direta.
        if ($this->curriculo) {
            $dados['curriculo_path'] = $this->curriculo->store('curriculos', 'local');
        }
        unset($dados['curriculo']);

        $dados['vaga_id'] = $this->vaga->id;
        $dados['status']  = 'recebida';

        AuditLogService::criar(Candidatura::class, $dados);

        $this->reset(['nome', 'email', 'telefone', 'curriculo']);
        session()->flash('sucesso', 'Candidatura registrada com sucesso.');
    }

    public function atualizarStatus(int $id, string $novoStatus): void
    {
        $candidatura = Candidatura::findOrFail($id);
        $this->authorize('update', $candidatura);

        AuditLogService::atualizar($candidatura, ['status' => $novoStatus, 'responsavel_id' => auth()->id()], 'atualizar_status');

        session()->flash('sucesso', 'Status da candidatura atualizado.');
    }

    /** RF13: RH registra esta candidatura como a aprovada para a vaga. */
    public function registrarAprovado(int $id): void
    {
        $candidatura = Candidatura::findOrFail($id);
        $this->authorize('registrarCandidatoAprovado', $this->vaga);

        AuditLogService::atualizar($candidatura, ['status' => 'aprovado', 'responsavel_id' => auth()->id()], 'aprovar_candidato');
        VagaFlowService::registrarCandidatoAprovado($this->vaga, auth()->user(), $candidatura);

        session()->flash('sucesso', 'Candidato aprovado registrado — vaga aguardando documentação.');
    }

    /** Atende pedido de eliminação de dados feito pelo titular (LGPD art. 18). */
    public function anonimizar(int $id): void
    {
        $candidatura = Candidatura::findOrFail($id);
        $this->authorize('anonimizar', $candidatura);

        LgpdAnonimizacaoService::anonimizarCandidatura($candidatura, 'solicitacao_titular');

        session()->flash('sucesso', 'Dados do candidato anonimizados conforme solicitado.');
    }

    public function render()
    {
        $candidaturas = $this->vaga->candidaturas()->with('responsavel')->orderByDesc('created_at')->get();

        return view('livewire.vagas.candidatura-index', compact('candidaturas'))
            ->layout('layouts.app', ['title' => "Candidaturas — {$this->vaga->titulo}"]);
    }
}
