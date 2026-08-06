<?php

namespace App\Livewire\Vagas;

use App\Models\VagaStatusSeletivo;
use App\Services\AuditLogService;
use Livewire\Component;

/** RF19: RH cadastra/edita as etapas seletivas flexíveis das vagas. */
class VagaStatusSeletivoManager extends Component
{
    public ?VagaStatusSeletivo $editando = null;

    public string $nome       = '';
    public string $ordem      = '0';
    public bool   $automatico = false;
    public bool   $ativo      = true;

    public function mount(): void
    {
        $this->authorize('viewAny', VagaStatusSeletivo::class);
    }

    protected function rules(): array
    {
        $uniqueRule = 'unique:vaga_status_seletivo,nome' . ($this->editando?->id ? ",{$this->editando->id}" : '');

        return [
            'nome'       => "required|string|max:80|{$uniqueRule}",
            'ordem'      => 'required|integer|min:0|max:1000',
            'automatico' => 'boolean',
            'ativo'      => 'boolean',
        ];
    }

    public function editar(int $id): void
    {
        $etapa = VagaStatusSeletivo::findOrFail($id);
        $this->authorize('update', $etapa);

        $this->editando   = $etapa;
        $this->nome       = $etapa->nome;
        $this->ordem      = (string) $etapa->ordem;
        $this->automatico = $etapa->automatico;
        $this->ativo      = $etapa->ativo;
    }

    public function cancelar(): void
    {
        $this->reset(['editando', 'nome', 'ordem', 'automatico']);
        $this->ativo = true;
    }

    public function salvar(): void
    {
        $dados = $this->validate();

        if ($this->editando) {
            $this->authorize('update', $this->editando);
            AuditLogService::atualizar($this->editando, $dados);
            session()->flash('sucesso', 'Etapa atualizada com sucesso.');
        } else {
            $this->authorize('create', VagaStatusSeletivo::class);
            AuditLogService::criar(VagaStatusSeletivo::class, $dados);
            session()->flash('sucesso', 'Etapa cadastrada com sucesso.');
        }

        $this->cancelar();
    }

    public function deletar(int $id): void
    {
        $etapa = VagaStatusSeletivo::findOrFail($id);
        $this->authorize('delete', $etapa);

        AuditLogService::excluir($etapa);
        session()->flash('sucesso', 'Etapa removida com sucesso.');
    }

    public function render()
    {
        $etapas = VagaStatusSeletivo::orderBy('ordem')->orderBy('nome')->get();

        return view('livewire.vagas.vaga-status-seletivo-manager', compact('etapas'))
            ->layout('layouts.app', ['title' => 'Etapas Seletivas']);
    }
}
