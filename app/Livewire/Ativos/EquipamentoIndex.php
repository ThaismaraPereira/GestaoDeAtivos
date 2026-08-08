<?php

namespace App\Livewire\Ativos;

use App\Models\Equipamento;
use App\Services\AuditLogService;
use Livewire\Component;
use Livewire\WithPagination;

class EquipamentoIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';
    public string $filterTipo = '';

    protected $queryString = ['search', 'filterStatus', 'filterTipo'];

    public function mount(): void
    {
        $this->authorize('viewAny', Equipamento::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function deletar(int $id): void
    {
        $equipamento = Equipamento::findOrFail($id);
        $this->authorize('delete', $equipamento);

        AuditLogService::excluir($equipamento);
        session()->flash('sucesso', 'Equipamento removido com sucesso.');
    }

    public function render()
    {
        $equipamentos = Equipamento::query()
            ->with(['usuario', 'tipo'])
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('patrimonio', 'like', "%{$this->search}%")
                    ->orWhere('marca', 'like', "%{$this->search}%")
                    ->orWhere('modelo', 'like', "%{$this->search}%");
            }))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterTipo, fn($q) => $q->where('tipo_id', $this->filterTipo))
            ->orderBy('patrimonio')
            ->paginate(15);

        $tipos = \App\Models\TipoEquipamento::where('ativo', true)->orderBy('nome')->get(['id', 'nome']);

        return view('livewire.ativos.equipamento-index', compact('equipamentos', 'tipos'))
            ->layout('layouts.app', ['title' => 'Equipamentos']);
    }
}