<?php

namespace App\Livewire\Tipos;

use App\Models\TipoEquipamento;
use App\Services\AuditLogService;
use Livewire\Component;

class TipoEquipamentoManager extends Component
{
    public ?TipoEquipamento $editando = null;

    public string $nome        = '';
    public string $descricao   = '';
    public bool   $ativo       = true;

    public function mount(): void
    {
        $this->authorize('viewAny', TipoEquipamento::class);
    }

    protected function rules(): array
    {
        $uniqueRule = 'unique:tipos_equipamento,nome' . ($this->editando?->id ? ",{$this->editando->id}" : '');

        return [
            'nome'      => "required|string|max:255|{$uniqueRule}",
            'descricao' => 'nullable|string|max:255',
            'ativo'     => 'boolean',
        ];
    }

    public function editar(int $id): void
    {
        $tipo = TipoEquipamento::findOrFail($id);
        $this->authorize('update', $tipo);

        $this->editando  = $tipo;
        $this->nome      = $tipo->nome;
        $this->descricao = $tipo->descricao ?? '';
        $this->ativo     = $tipo->ativo;
    }

    public function cancelar(): void
    {
        $this->reset(['editando', 'nome', 'descricao']);
        $this->ativo = true;
    }

    public function salvar(): void
    {
        $dados = $this->validate();
        $dados['descricao'] = $dados['descricao'] ?: null;

        if ($this->editando) {
            $this->authorize('update', $this->editando);
            AuditLogService::atualizar($this->editando, $dados);
            session()->flash('sucesso', 'Tipo atualizado com sucesso.');
        } else {
            $this->authorize('create', TipoEquipamento::class);
            AuditLogService::criar(TipoEquipamento::class, $dados);
            session()->flash('sucesso', 'Tipo cadastrado com sucesso.');
        }

        $this->cancelar();
    }

    public function deletar(int $id): void
    {
        $tipo = TipoEquipamento::findOrFail($id);
        $this->authorize('delete', $tipo);

        if ($tipo->equipamentos()->exists()) {
            session()->flash('erro', 'Não é possível remover: existem equipamentos vinculados a este tipo.');
            return;
        }

        AuditLogService::excluir($tipo);
        session()->flash('sucesso', 'Tipo removido com sucesso.');
    }

    public function render()
    {
        $tipos = TipoEquipamento::orderBy('nome')->get();

        return view('livewire.tipos.tipo-equipamento-manager', compact('tipos'))
            ->layout('layouts.app', ['title' => 'Tipos de Equipamento']);
    }
}
