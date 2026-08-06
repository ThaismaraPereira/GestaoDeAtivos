<?php

namespace App\Livewire\Usuarios;

use App\Models\User;
use App\Services\AuditLogService;
use Livewire\Component;
use Livewire\WithPagination;

class UsuarioIndex extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = ['search'];

    public function mount(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function alternarAtivo(int $id): void
    {
        $usuario = User::findOrFail($id);
        $this->authorize('desativar', $usuario);

        $novoAtivo = ! $usuario->ativo;
        AuditLogService::atualizar($usuario, ['ativo' => $novoAtivo], $novoAtivo ? 'ativar' : 'desativar');

        session()->flash('sucesso', $novoAtivo ? 'Usuário ativado.' : 'Usuário desativado.');
    }

    public function render()
    {
        $usuarios = User::query()
            ->with('roles')
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%");
            }))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.usuarios.usuario-index', compact('usuarios'))
            ->layout('layouts.app', ['title' => 'Usuários']);
    }
}
