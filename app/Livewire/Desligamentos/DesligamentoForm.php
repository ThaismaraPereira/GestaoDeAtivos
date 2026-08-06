<?php

namespace App\Livewire\Desligamentos;

use App\Models\Desligamento;
use App\Models\User;
use App\Services\DesligamentoFlowService;
use Livewire\Component;

class DesligamentoForm extends Component
{
    public ?Desligamento $desligamento = null;

    public ?int   $colaborador_id     = null;
    public string $motivo             = 'demissao';
    public string $motivo_detalhe     = '';
    public string $data_desligamento  = '';

    protected function rules(): array
    {
        return [
            'colaborador_id'    => 'required|exists:users,id',
            'motivo'            => 'required|in:demissao,pedido_demissao,fim_contrato,aposentadoria,outro',
            'motivo_detalhe'    => 'nullable|string|max:2000',
            'data_desligamento' => 'required|date',
        ];
    }

    public function mount(?Desligamento $desligamento = null): void
    {
        if ($desligamento?->exists) {
            $this->authorize('view', $desligamento);
            $this->desligamento = $desligamento;
        } else {
            $this->authorize('create', Desligamento::class);
        }
    }

    /** RF21: motivo é sigiloso — delega a regra ao model (mesma usada na listagem). */
    public function podeVerMotivo(): bool
    {
        return $this->desligamento
            ? $this->desligamento->motivoVisivelPara(auth()->user())
            : true;
    }

    public function salvar(): void
    {
        $dados = $this->validate();
        $colaborador = User::findOrFail($dados['colaborador_id']);

        DesligamentoFlowService::abrirProcesso(
            $colaborador,
            auth()->user(),
            $dados['motivo'],
            $dados['motivo_detalhe'] ?: null,
            $dados['data_desligamento'],
        );

        session()->flash('sucesso', 'Processo de desligamento iniciado com sigilo automático.');
        $this->redirect(route('desligamentos.index'), navigate: true);
    }

    public function render()
    {
        $usuarios = User::where('ativo', true)->orderBy('name')->get(['id', 'name']);
        $titulo   = $this->desligamento?->exists ? 'Detalhes do Desligamento' : 'Novo Desligamento';

        return view('livewire.desligamentos.desligamento-form', compact('usuarios', 'titulo'))
            ->layout('layouts.app', ['title' => $titulo]);
    }
}
