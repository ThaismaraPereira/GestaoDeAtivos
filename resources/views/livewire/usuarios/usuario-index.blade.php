<div>
<x-page-header title="Usuários" description="Gerencie os usuários e permissões.">
    <x-slot name="action">
        @can('create', App\Models\User::class)
            <a href="{{ route('usuarios.create') }}" wire:navigate
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                + Novo Usuário
            </a>
        @endcan
    </x-slot>
</x-page-header>

@if (session('sucesso'))
    <div role="status" aria-live="polite" class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
@endif

{{-- Filtros --}}
<div class="mb-4">
    <label for="usu-busca" class="mb-1.5 block text-sm font-medium text-slate-700">Buscar</label>
    <div class="relative sm:max-w-xs">
        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400" aria-hidden="true">
            <x-icon name="search" class="h-4 w-4" />
        </span>
        <input wire:model.live.debounce.300ms="search" id="usu-busca" type="text"
               placeholder="Buscar por nome ou e-mail…"
               class="w-full rounded-lg border border-slate-300 pl-9 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30" />
    </div>
</div>

{{-- Contagem --}}
<p class="mb-3 text-sm text-slate-500">{{ $usuarios->total() }} usuário(s) encontrado(s)</p>
    {{-- Mobile: cards --}}
    <div class="md:hidden space-y-3">
        @forelse ($usuarios as $usuario)
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium text-sm text-slate-800">{{ $usuario->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $usuario->email }}</p>
                        <p class="text-xs text-slate-500">{{ $usuario->departamento ?? '—' }}</p>
                    </div>
                    <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $usuario->ativo ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $usuario->ativo ? 'Ativo' : 'Inativo' }}
                    </span>
                </div>
                <div class="mt-2 flex flex-wrap gap-1">
                    @forelse ($usuario->roles as $role)
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">{{ $role->name }}</span>
                    @empty
                        <span class="text-xs text-slate-500">Sem perfil</span>
                    @endforelse
                </div>
                <div class="mt-3 flex items-center justify-end gap-1.5">
                    @can('update', $usuario)
                        <x-icon-button label="Editar {{ $usuario->name }}" color="indigo">
                            <x-icon name="pencil" class="h-4 w-4" />
                        </x-icon-button>
                        <a href="{{ route('usuarios.edit', $usuario) }}" wire:navigate class="sr-only">Editar</a>
                    @endcan
                    @can('desativar', $usuario)
                        <x-icon-button label="{{ $usuario->ativo ? 'Desativar' : 'Ativar' }} {{ $usuario->name }}" color="{{ $usuario->ativo ? 'red' : 'green' }}">
                            @if ($usuario->ativo)
                                <x-icon name="x-mark" class="h-4 w-4" />
                            @else
                                <x-icon name="check" class="h-4 w-4" />
                            @endif
                        </x-icon-button>
                        <button wire:click="alternarAtivo({{ $usuario->id }})" class="sr-only"
                                wire:confirm="Confirma {{ $usuario->ativo ? 'desativar' : 'ativar' }} {{ $usuario->name }}?">Toggle ativo</button>
                    @endcan
                </div>
            </div>
        @empty
            @php $acaoUsuarioMobile = ''; @endphp
            @can('create', App\Models\User::class)
                @php $acaoUsuarioMobile = '<a href=\"'.route('usuarios.create').'\" wire:navigate class=\"inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2\">+ Novo Usuário</a>'; @endphp
            @endcan
            <x-empty-state title="Nenhum usuário encontrado" message="Cadastre um novo usuário para começar." :action="$acaoUsuarioMobile" />
        @endforelse
    </div>

    <div class="hidden md:block overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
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
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $usuario->name }}</td>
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
                            <div class="flex flex-wrap items-center gap-1.5">
                                @can('update', $usuario)
                                    <x-icon-button label="Editar {{ $usuario->name }}" color="indigo">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </x-icon-button>
                                    <a href="{{ route('usuarios.edit', $usuario) }}" wire:navigate class="sr-only">Editar</a>
                                @endcan
                                @can('desativar', $usuario)
                                    <x-icon-button label="{{ $usuario->ativo ? 'Desativar' : 'Ativar' }} {{ $usuario->name }}" color="{{ $usuario->ativo ? 'red' : 'green' }}">
                                        @if ($usuario->ativo)
                                            <x-icon name="x-mark" class="h-4 w-4" />
                                        @else
                                            <x-icon name="check" class="h-4 w-4" />
                                        @endif
                                    </x-icon-button>
                                    <button wire:click="alternarAtivo({{ $usuario->id }})" class="sr-only"
                                            wire:confirm="Confirma {{ $usuario->ativo ? 'desativar' : 'ativar' }} {{ $usuario->name }}?">Toggle ativo</button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            @php $acaoUsuario = ''; @endphp
                            @can('create', App\Models\User::class)
                                @php $acaoUsuario = '<a href=\"'.route('usuarios.create').'\" wire:navigate class=\"inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2\">+ Novo Usuário</a>'; @endphp
                            @endcan
                            <x-empty-state title="Nenhum usuário encontrado" message="Cadastre um novo usuário para começar." :action="$acaoUsuario" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $usuarios->links() }}
    </div>

</div>
