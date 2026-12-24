<?php

namespace App\Livewire\Ativos;

use App\Models\Equipamento;
use App\Models\EquipamentoAtribuicao;
use App\Models\TipoEquipamento;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\EquipamentoManutencaoService;
use Livewire\Component;

class EquipamentoForm extends Component
{
    public ?Equipamento $equipamento = null;

    public string $patrimonio      = '';
    public ?int   $tipo_id         = null;
    public string $marca           = '';
    public string $modelo          = '';
    public string $numero_serie    = '';
    public string $status          = 'disponivel';
    public ?int   $usuario_id      = null;
    public string $data_aquisicao  = '';
    public string $valor_aquisicao = '';
    public string $garantia_ate    = '';
    public string $observacoes     = '';

    // RF01: sub-formulário de manutenção/avaliação de dano (só existe quando editando um equipamento já salvo).
    public string $manutencaoTipo        = 'manutencao_preventiva';
    public string $manutencaoDescricao   = '';
    public string $manutencaoGravidade   = '';
    public string $manutencaoCusto       = '';
    public string $manutencaoData        = '';
    public string $conclusaoDescricao    = '';

    // Objetivo específico (b): avaliação de devolução (status aguardando_avaliacao).
    public string $avaliacaoEstado      = 'sem_dano';
    public string $avaliacaoDescricao   = '';
    public string $avaliacaoCausa       = 'desgaste_natural';
    public string $avaliacaoCusto       = '';
    public bool   $avaliacaoCobrar      = false;

    protected function rules(): array
    {
        $uniqueRule = 'unique:equipamentos,patrimonio' . ($this->equipamento?->id ? ",{$this->equipamento->id}" : '');

        return [
            'patrimonio'      => "required|string|{$uniqueRule}",
            'tipo_id'         => 'required|exists:tipos_equipamento,id',
            'marca'           => 'required|string|max:255',
            'modelo'          => 'required|string|max:255',
            'numero_serie'    => 'nullable|string|max:255',
            'status'          => 'required|in:disponivel,em_uso,manutencao,descartado,aguardando_avaliacao',
            'usuario_id'      => 'nullable|required_if:status,em_uso|prohibited_if:status,disponivel,descartado,aguardando_avaliacao|exists:users,id',
            'data_aquisicao'  => 'required|date',
            'valor_aquisicao' => 'nullable|numeric|min:0|max:99999999.99',
            'garantia_ate'    => 'nullable|date',
            'observacoes'     => 'nullable|string|max:2000',
        ];
    }

    public function mount(?Equipamento $equipamento = null): void
    {
        if ($equipamento?->exists) {
            $this->authorize('update', $equipamento);
            $this->equipamento     = $equipamento;
            $this->patrimonio      = $equipamento->patrimonio;
            $this->tipo_id         = $equipamento->tipo_id;
            $this->marca           = $equipamento->marca;
            $this->modelo          = $equipamento->modelo;
            $this->numero_serie    = $equipamento->numero_serie ?? '';
            $this->status          = $equipamento->status;
            $this->usuario_id      = $equipamento->usuario_id;
            $this->data_aquisicao  = $equipamento->data_aquisicao->format('Y-m-d');
            $this->valor_aquisicao = $equipamento->valor_aquisicao ?? '';
            $this->garantia_ate    = $equipamento->garantia_ate?->format('Y-m-d') ?? '';
            $this->observacoes     = $equipamento->observacoes ?? '';
        } else {
            $this->authorize('create', Equipamento::class);
        }
    }

    public function salvar(): void
    {
        $dados = $this->validate();

        $dados['valor_aquisicao'] = $dados['valor_aquisicao'] ?: null;
        $dados['garantia_ate']    = $dados['garantia_ate'] ?: null;
        $dados['numero_serie']    = $dados['numero_serie'] ?: null;
        $dados['usuario_id']      = $dados['usuario_id'] ?: null;

        if ($this->equipamento?->exists) {
            AuditLogService::atualizar($this->equipamento, $dados);
            session()->flash('sucesso', 'Equipamento atualizado com sucesso.');
        } else {
            AuditLogService::criar(Equipamento::class, $dados);
            session()->flash('sucesso', 'Equipamento cadastrado com sucesso.');
        }

        $this->redirect(route('equipamentos.index'), navigate: true);
    }

    /** RF01: registra uma manutenção (preventiva/corretiva) ou avaliação de dano no histórico. */
    public function registrarManutencao(): void
    {
        $this->authorize('update', $this->equipamento);

        $dados = $this->validate([
            'manutencaoTipo'      => 'required|in:manutencao_preventiva,manutencao_corretiva,avaliacao_dano',
            'manutencaoDescricao' => 'required|string|max:2000',
            'manutencaoGravidade' => 'nullable|in:leve,moderado,grave',
            'manutencaoCusto'     => 'nullable|numeric|min:0|max:99999999.99',
            'manutencaoData'      => 'required|date',
        ]);

        EquipamentoManutencaoService::registrar(
            $this->equipamento,
            auth()->user(),
            $dados['manutencaoTipo'],
            $dados['manutencaoDescricao'],
            $dados['manutencaoGravidade'] ?: null,
            $dados['manutencaoCusto'] !== '' ? (float) $dados['manutencaoCusto'] : null,
            $dados['manutencaoData'],
        );

        $this->equipamento->refresh();
        $this->status = $this->equipamento->status;
        $this->reset(['manutencaoDescricao', 'manutencaoGravidade', 'manutencaoCusto', 'manutencaoData']);
        session()->flash('sucesso', 'Registro adicionado ao histórico do equipamento.');
    }

    /** RF01: encerra a manutenção em andamento e volta o equipamento ao status anterior. */
    public function concluirManutencao(): void
    {
        $this->authorize('update', $this->equipamento);
        $this->validate(['conclusaoDescricao' => 'required|string|max:2000']);

        EquipamentoManutencaoService::concluir($this->equipamento, auth()->user(), $this->conclusaoDescricao);

        $this->equipamento->refresh();
        $this->status = $this->equipamento->status;
        $this->reset(['conclusaoDescricao']);
        session()->flash('sucesso', 'Manutenção concluída — equipamento disponível novamente.');
    }

    /**
     * Cobrança só é válida com causa mau_uso — se o TI trocar a causa depois
     * de marcar o checkbox, desmarca sozinho para não travar a validação.
     */
    public function updatedAvaliacaoCausa(): void
    {
        if ($this->avaliacaoCausa !== 'mau_uso') {
            $this->avaliacaoCobrar = false;
        }
    }

    /**
     * Objetivo específico (b): avalia a devolução do equipamento que veio do
     * desligamento. Só faz sentido enquanto o status é aguardando_avaliacao.
     */
    public function avaliarDevolucao(): void
    {
        $this->authorize('update', $this->equipamento);

        if ($this->equipamento->status !== 'aguardando_avaliacao') {
            $this->addError('avaliacaoEstado', 'O equipamento não está aguardando avaliação.');

            return;
        }

        $dados = $this->validate([
            'avaliacaoEstado'    => 'required|in:sem_dano,dano_leve,dano_moderado,dano_grave',
            'avaliacaoDescricao' => 'required|string|max:2000',
            'avaliacaoCausa'     => 'required|in:desgaste_natural,mau_uso,indeterminada',
            'avaliacaoCusto'     => 'nullable|numeric|min:0|max:99999999.99',
            // Cobrança só faz sentido quando a causa é mau uso (regra da proposta).
            'avaliacaoCobrar'    => ['boolean', function (string $atributo, $valor, $falhar) {
                if ($valor && $this->avaliacaoCausa !== 'mau_uso') {
                    $falhar('Só é possível cobrar do colaborador quando a causa é mau uso.');
                }
            }],
        ]);

        // Campo numérico vazio chega como "" — normaliza para null.
        $custo = $dados['avaliacaoCusto'] ?? null;
        $custo = ($custo === null || $custo === '') ? null : (float) $custo;

        EquipamentoManutencaoService::avaliarDevolucao(
            $this->equipamento,
            auth()->user(),
            $dados['avaliacaoEstado'],
            $dados['avaliacaoDescricao'],
            $dados['avaliacaoCausa'],
            $custo,
            (bool) $this->avaliacaoCobrar,
            $this->equipamento->ultimoUsuarioDaAtribuicao(),
        );

        $this->equipamento->refresh();
        $this->status = $this->equipamento->status;
        $this->reset(['avaliacaoDescricao', 'avaliacaoCusto', 'avaliacaoCobrar']);
        session()->flash('sucesso', 'Avaliação de devolução registrada.');
    }

    public function render()
    {
        $tipos       = TipoEquipamento::where('ativo', true)->orderBy('nome')->get(['id', 'nome']);
        $usuarios    = User::orderBy('name')->get(['id', 'name']);
        $titulo      = $this->equipamento?->exists ? 'Editar Equipamento' : 'Novo Equipamento';
        $manutencoes = $this->equipamento?->exists
            ? $this->equipamento->manutencoes()->with(['responsavel', 'colaboradorAvaliado'])->get()
            : collect();

        // Objetivo específico (b): histórico de uso e último colaborador (avaliado na devolução).
        // Uma consulta só serve à tabela, ao total e ao colaborador avaliado (evita N+1).
        $atribuicoes = $this->equipamento?->exists
            ? $this->equipamento->atribuicoes()->with('usuario')->get()
            : collect();
        $tempoTotalUsoDias   = (int) $atribuicoes->sum(fn (EquipamentoAtribuicao $a) => $a->duracaoEmDias());
        $colaboradorAvaliado = $atribuicoes->first()?->usuario;

        return view('livewire.ativos.equipamento-form', compact(
            'tipos',
            'usuarios',
            'titulo',
            'manutencoes',
            'atribuicoes',
            'tempoTotalUsoDias',
            'colaboradorAvaliado',
        ))->layout('layouts.app', ['title' => $titulo]);
    }
}
