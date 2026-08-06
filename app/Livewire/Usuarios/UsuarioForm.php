<?php

namespace App\Livewire\Usuarios;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class UsuarioForm extends Component
{
    public ?User $usuario = null;

    public string $name     = '';
    public string $email    = '';
    public string $departamento = '';
    public string $password = '';
    public array  $rolesSelecionadas = [];
    public bool   $ativo    = true;

    protected function rules(): array
    {
        $uniqueRule = 'unique:users,email' . ($this->usuario?->id ? ",{$this->usuario->id}" : '');
        $senhaRule  = $this->usuario?->exists ? 'nullable|string|min:8|max:72' : 'required|string|min:8|max:72';

        return [
            'name'              => 'required|string|max:255',
            'email'             => "required|email|max:255|{$uniqueRule}",
            'departamento'      => 'nullable|string|max:100',
            'password'          => $senhaRule,
            'rolesSelecionadas' => 'required|array|min:1',
            'ativo'             => 'boolean',
        ];
    }

    public function mount(?User $usuario = null): void
    {
        if ($usuario?->exists) {
            $this->authorize('update', $usuario);
            $this->usuario           = $usuario;
            $this->name              = $usuario->name;
            $this->email             = $usuario->email;
            $this->departamento      = $usuario->departamento ?? '';
            $this->ativo             = $usuario->ativo;
            $this->rolesSelecionadas = $usuario->roles->pluck('name')->toArray();
        } else {
            $this->authorize('create', User::class);
        }
    }

    public function salvar(): void
    {
        $dados = $this->validate();

        if ($this->usuario?->exists) {
            $update = [
                'name' => $dados['name'],
                'email' => $dados['email'],
                'departamento' => $dados['departamento'] ?: null,
                'ativo' => $dados['ativo'],
            ];
            if (! empty($dados['password'])) {
                $update['password'] = Hash::make($dados['password']);
            }

            AuditLogService::atualizar($this->usuario, $update);
            $this->sincronizarRolesComLog($this->usuario, $dados['rolesSelecionadas']);

            session()->flash('sucesso', 'Usuário atualizado com sucesso.');
        } else {
            $usuario = AuditLogService::criar(User::class, [
                'name'              => $dados['name'],
                'email'             => $dados['email'],
                'departamento'      => $dados['departamento'] ?: null,
                'password'          => Hash::make($dados['password']),
                'ativo'             => $dados['ativo'],
                'email_verified_at' => now(),
            ]);
            $this->sincronizarRolesComLog($usuario, $dados['rolesSelecionadas']);

            session()->flash('sucesso', 'Usuário cadastrado com sucesso.');
        }

        $this->redirect(route('usuarios.index'), navigate: true);
    }

    /**
     * Sincroniza os perfis (RBAC) do usuário e registra a mudança no log
     * de auditoria — sem isso, uma elevação de privilégio via atribuição
     * de perfil não ficaria rastreável (STRIDE: Repúdio).
     */
    private function sincronizarRolesComLog(User $usuario, array $novasRoles): void
    {
        $antes = $usuario->roles->pluck('name')->sort()->values()->all();
        $usuario->syncRoles($novasRoles);
        $depois = collect($novasRoles)->sort()->values()->all();

        if ($antes !== $depois) {
            AuditLogService::registrar('sincronizar_perfis', $usuario, ['perfis' => $antes], ['perfis' => $depois]);
        }
    }

    public function render()
    {
        $rolesDisponiveis = Role::orderBy('name')->pluck('name');
        $titulo           = $this->usuario?->exists ? 'Editar Usuário' : 'Novo Usuário';

        return view('livewire.usuarios.usuario-form', compact('rolesDisponiveis', 'titulo'))
            ->layout('layouts.app', ['title' => $titulo]);
    }
}
