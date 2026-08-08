<?php

namespace App\Livewire\Licencas;

use App\Models\Licenca;
use App\Services\AuditLogService;
use Livewire\Component;
use Livewire\WithPagination;

class LicencaIndex extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function mount(): void
    {
        $this->authorize('viewAny', Licenca::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function deletar(int $id): void
    {
        $licenca = Licenca::findOrFail($id);
        $this->authorize('delete', $licenca);

        AuditLogService::excluir($licenca);
        session()->flash('sucesso', 'Licença removida com sucesso.');
    }

    public function render()
    {
        $licencas = Licenca::query()
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('software', 'like', "%{$this->search}%")
                    ->orWhere('fornecedor', 'like', "%{$this->search}%");
            }))
            ->orderBy('software')
            ->paginate(15);

        return view('livewire.licencas.licenca-index', compact('licencas'))
            ->layout('layouts.app', ['title' => 'Licenças']);
    }
}
