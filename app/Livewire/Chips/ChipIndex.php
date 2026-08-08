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

    protected $queryString = ['search', 'filterStatus'];

    public function mount(): void
    {
        $this->authorize('viewAny', Chip::class);
    }

    public function updatingSearch(): void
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
            ->orderBy('numero')
            ->paginate(15);

        return view('livewire.chips.chip-index', compact('chips'))
            ->layout('layouts.app', ['title' => 'Chips']);
    }
}
