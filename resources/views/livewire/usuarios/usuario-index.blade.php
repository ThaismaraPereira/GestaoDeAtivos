<div>
    @if (session('sucesso'))
        <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
    @endif

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Usuários</h1>
        @can('create', App\Models\User::class)
            <a href="{{ route('usuarios.create') }}" wire:navigate
               class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                + Novo Usuário
            </a>
        @endcan
    </div>

    <div class="mb-4">
        <input wire:model.live.debounce.300ms="search" type="text"
               placeholder="Buscar por nome ou e-mail..."
               class="w-72 rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nome</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">E-mail</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Departamento</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Perfis</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($usuarios as $usuario)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">{{ $usuario->name }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $usuario->email }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $usuario->departamento ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @forelse ($usuario->roles as $role)
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">{{ $role->name }}</span>
                                @empty
                                    <span class="text-xs text-slate-500">Sem perfil</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $usuario->ativo ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $usuario->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                @can('update', $usuario)
                                    <a href="{{ route('usuarios.edit', $usuario) }}" wire:navigate class="font-medium text-indigo-600 hover:text-indigo-800">Editar</a>
                                @endcan
                                @can('desativar', $usuario)
                                    <button wire:click="alternarAtivo({{ $usuario->id }})"
                                            wire:confirm="Confirma {{ $usuario->ativo ? 'desativar' : 'ativar' }} {{ $usuario->name }}?"
                                            class="text-{{ $usuario->ativo ? 'red' : 'green' }}-600 hover:underline">
                                        {{ $usuario->ativo ? 'Desativar' : 'Ativar' }}
                                    </button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Nenhum usuário encontrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $usuarios->links() }}
    </div>
</div>
