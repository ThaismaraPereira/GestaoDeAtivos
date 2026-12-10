<?php

namespace App\Livewire\Chips;

use App\Models\Chip;
use App\Services\AuditLogService;
use Livewire\Component;
use Livewire\WithPagination;

class ChipIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';
    public string $filterSituacao = '';

    protected $queryString = ['search', 'filterStatus', 'filterSituacao'];

    public function mount(): void
    {
        $this->authorize('viewAny', Chip::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatingFilterSituacao(): void
    {
        $this->resetPage();
    }

    public function deletar(int $id): void
    {
        $chip = Chip::findOrFail($id);
        $this->authorize('delete', $chip);

        AuditLogService::excluir($chip);
        session()->flash('sucesso', 'Chip removido com sucesso.');
    }

    public function render()
    {
        $chips = Chip::query()
            ->with(['usuario', 'equipamento'])
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('numero', 'like', "%{$this->search}%")
                    ->orWhere('operadora', 'like', "%{$this->search}%");
            }))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            // Filtro pela mesma regra de Chip::situacaoContrato(): o último dia
            // de fidelidade ainda conta como fidelidade vigente.
            ->when($this->filterSituacao === 'com_fidelidade', fn ($q) => $q
                ->whereNotNull('fidelidade_ate')
                ->whereDate('fidelidade_ate', '>=', today()))
            ->when($this->filterSituacao === 'livre_para_cancelar', fn ($q) => $q
                ->where(fn ($q) => $q
                    ->whereNull('fidelidade_ate')
                    ->orWhereDate('fidelidade_ate', '<', today())))
            ->orderBy('numero')
            ->paginate(15);

        return view('livewire.chips.chip-index', compact('chips'))
            ->layout('layouts.app', ['title' => 'Chips']);
    }
}
