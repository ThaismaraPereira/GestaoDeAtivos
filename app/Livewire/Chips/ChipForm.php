<?php

namespace App\Livewire\Chips;

use App\Models\Chip;
use App\Models\Equipamento;
use App\Models\User;
use App\Services\AuditLogService;
use Livewire\Component;

class ChipForm extends Component
{
    public ?Chip $chip = null;

    public string $numero         = '';
    public string $operadora      = '';
    public string $iccid          = '';
    public string $status         = 'ativo';
    public ?int   $equipamento_id = null;
    public ?int   $usuario_id     = null;
    public string $plano          = '';
    public string $valor_mensal   = '';
    public string $data_ativacao  = '';
    // Fidelidade/cancelamento (objetivo específico c).
    public string $contrato_inicio     = '';
    public string $fidelidade_ate      = '';
    public string $multa_cancelamento  = '';
    public string $observacoes    = '';

    protected function rules(): array
    {
        return [
            'numero'         => 'required|string|max:255',
            'operadora'      => 'required|string|max:255',
            'iccid'          => 'nullable|string|max:255',
            'status'         => 'required|in:ativo,inativo,suspenso',
            'equipamento_id' => 'nullable|exists:equipamentos,id',
            'usuario_id'     => 'nullable|exists:users,id',
            'plano'          => 'nullable|string|max:255',
            'valor_mensal'   => 'nullable|numeric|min:0|max:999999.99',
            'data_ativacao'  => 'nullable|date',
            // Fidelidade não pode terminar antes do início do contrato —
            // a comparação só faz sentido quando há data inicial informada.
            'contrato_inicio'    => 'nullable|date',
            'fidelidade_ate'     => array_filter([
                'nullable',
                'date',
                $this->contrato_inicio !== '' ? 'after_or_equal:contrato_inicio' : null,
            ]),
            'multa_cancelamento' => 'nullable|numeric|min:0|max:99999999.99',
            'observacoes'    => 'nullable|string|max:2000',
        ];
    }

    public function mount(?Chip $chip = null): void
    {
        if ($chip?->exists) {
            $this->authorize('update', $chip);
            $this->chip           = $chip;
            $this->numero         = $chip->numero;
            $this->operadora      = $chip->operadora;
            $this->iccid          = $chip->iccid ?? '';
            $this->status         = $chip->status;
            $this->equipamento_id = $chip->equipamento_id;
            $this->usuario_id     = $chip->usuario_id;
            $this->plano          = $chip->plano ?? '';
            $this->valor_mensal   = $chip->valor_mensal ?? '';
            $this->data_ativacao  = $chip->data_ativacao?->format('Y-m-d') ?? '';
            $this->contrato_inicio     = $chip->contrato_inicio?->format('Y-m-d') ?? '';
            $this->fidelidade_ate      = $chip->fidelidade_ate?->format('Y-m-d') ?? '';
            $this->multa_cancelamento  = $chip->multa_cancelamento ?? '';
            $this->observacoes    = $chip->observacoes ?? '';
        } else {
            $this->authorize('create', Chip::class);
        }
    }

    public function salvar(): void
    {
        $dados = $this->validate();

        $dados['iccid']          = $dados['iccid'] ?: null;
        $dados['equipamento_id'] = $dados['equipamento_id'] ?: null;
        $dados['usuario_id']     = $dados['usuario_id'] ?: null;
        $dados['plano']          = $dados['plano'] ?: null;
        $dados['valor_mensal']   = $dados['valor_mensal'] ?: null;
        $dados['data_ativacao']  = $dados['data_ativacao'] ?: null;
        $dados['contrato_inicio']    = $dados['contrato_inicio'] ?: null;
        $dados['fidelidade_ate']     = $dados['fidelidade_ate'] ?: null;
        $dados['multa_cancelamento'] = $dados['multa_cancelamento'] ?: null;

        if ($this->chip?->exists) {
            AuditLogService::atualizar($this->chip, $dados);
            session()->flash('sucesso', 'Chip atualizado com sucesso.');
        } else {
            AuditLogService::criar(Chip::class, $dados);
            session()->flash('sucesso', 'Chip cadastrado com sucesso.');
        }

        $this->redirect(route('chips.index'), navigate: true);
    }

    public function render()
    {
        $equipamentos = Equipamento::orderBy('patrimonio')->get(['id', 'patrimonio']);
        $usuarios     = User::orderBy('name')->get(['id', 'name']);
        $titulo       = $this->chip?->exists ? 'Editar Chip' : 'Novo Chip';

        return view('livewire.chips.chip-form', compact('equipamentos', 'usuarios', 'titulo'))
            ->layout('layouts.app', ['title' => $titulo]);
    }
}
