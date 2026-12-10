<?php

use App\Livewire\Actions\Logout;
use App\Support\Roles;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }

    public function podeVerVagas(): bool
    {
        return auth()->user()->hasAnyRole(Roles::MODULO_VAGAS);
    }

    public function podeVerDesligamentos(): bool
    {
        return auth()->user()->hasAnyRole([
            Roles::AUTORIDADE, Roles::GESTOR, Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO,
            Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP,
        ]);
    }
}; ?>

<nav x-data="{ open: false }" class="border-b border-slate-200 bg-white">
    <!-- Primary Navigation Menu -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex">
                <!-- Logo -->
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white" aria-hidden="true">
                            <x-application-logo class="h-5 w-5" />
                        </span>
                        <span class="hidden text-sm font-bold tracking-tight text-slate-900 lg:block">Gestão de Ativos de TI</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex sm:items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @can('viewAny', App\Models\Equipamento::class)
                        <x-nav-link :href="route('equipamentos.index')" :active="request()->routeIs('equipamentos.*')" wire:navigate>
                            {{ __('Equipamentos') }}
                        </x-nav-link>
                    @endcan

                    @can('viewAny', App\Models\Licenca::class)
                        <x-nav-link :href="route('licencas.index')" :active="request()->routeIs('licencas.*')" wire:navigate>
                            {{ __('Licenças') }}
                        </x-nav-link>
                    @endcan

                    @can('viewAny', App\Models\Chip::class)
                        <x-nav-link :href="route('chips.index')" :active="request()->routeIs('chips.*')" wire:navigate>
                            {{ __('Chips') }}
                        </x-nav-link>
                    @endcan

                    @can('responder', App\Models\PesquisaSatisfacao::class)
                        <x-nav-link :href="route('pesquisa-satisfacao.index')" :active="request()->routeIs('pesquisa-satisfacao.index')" wire:navigate>
                            {{ __('Satisfação') }}
                        </x-nav-link>
                    @endcan

                    @can('viewRespostas', App\Models\PesquisaSatisfacao::class)
                        <x-nav-link :href="route('pesquisa-satisfacao.resultados')" :active="request()->routeIs('pesquisa-satisfacao.resultados')" wire:navigate>
                            {{ __('Resultados') }}
                        </x-nav-link>
                    @endcan

                    @can('viewAny', App\Models\TipoEquipamento::class)
                        <x-nav-link :href="route('tipos-equipamento.index')" :active="request()->routeIs('tipos-equipamento.*')" wire:navigate>
                            {{ __('Tipos') }}
                        </x-nav-link>
                    @endcan

                    @auth
                        @if ($this->podeVerVagas())
                            <x-nav-link :href="route('vagas.index')" :active="request()->routeIs('vagas.*')" wire:navigate>
                                {{ __('Vagas') }}
                            </x-nav-link>
                        @endif

                        @if ($this->podeVerDesligamentos())
                            <x-nav-link :href="route('desligamentos.index')" :active="request()->routeIs('desligamentos.*')" wire:navigate>
                                {{ __('Desligamentos') }}
                            </x-nav-link>
                        @endif

                        @can('viewAny', App\Models\User::class)
                            <x-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.*')" wire:navigate>
                                {{ __('Usuários') }}
                            </x-nav-link>
                        @endcan
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:ms-6 sm:flex sm:items-center sm:gap-1">
                <livewire:notification-bell />

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" aria-haspopup="true" :aria-expanded="open.toString()" aria-label="Menu do usuário" class="flex items-center gap-2 rounded-lg py-1.5 pl-1.5 pr-3 text-sm text-slate-600 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700"
                                  x-data="{{ json_encode(['name' => auth()->user()->name]) }}"
                                  x-text="name.split(' ').map(n => n[0]).slice(0,2).join('').toUpperCase()"
                                  x-on:profile-updated.window="name = $event.detail.name"
                                  aria-hidden="true"></span>

                            <span class="font-medium text-slate-700" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></span>

                            <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            {{ __('Perfil') }}
                        </x-dropdown-link>

                        @can('viewAny', App\Models\VagaStatusSeletivo::class)
                            <x-dropdown-link :href="route('vagas.status-seletivo')" wire:navigate>
                                {{ __('Etapas Seletivas') }}
                            </x-dropdown-link>
                        @endcan

                        <!-- Authentication -->
                        <button wire:click="logout" class="w-full text-start">
                            <x-dropdown-link>
                                {{ __('Sair') }}
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button type="button" @click="open = ! open" aria-label="Abrir menu de navegação" :aria-expanded="open.toString()" aria-controls="menu-mobile" class="inline-flex items-center justify-center rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div id="menu-mobile" :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-slate-100 sm:hidden">
        <div class="space-y-1 px-3 pb-3 pt-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @can('viewAny', App\Models\Equipamento::class)
                <x-responsive-nav-link :href="route('equipamentos.index')" :active="request()->routeIs('equipamentos.*')" wire:navigate>
                    {{ __('Equipamentos') }}
                </x-responsive-nav-link>
            @endcan

            @can('viewAny', App\Models\Licenca::class)
                <x-responsive-nav-link :href="route('licencas.index')" :active="request()->routeIs('licencas.*')" wire:navigate>
                    {{ __('Licenças') }}
                </x-responsive-nav-link>
            @endcan

            @can('viewAny', App\Models\Chip::class)
                <x-responsive-nav-link :href="route('chips.index')" :active="request()->routeIs('chips.*')" wire:navigate>
                    {{ __('Chips') }}
                </x-responsive-nav-link>
            @endcan

            @can('responder', App\Models\PesquisaSatisfacao::class)
                <x-responsive-nav-link :href="route('pesquisa-satisfacao.index')" :active="request()->routeIs('pesquisa-satisfacao.index')" wire:navigate>
                    {{ __('Satisfação') }}
                </x-responsive-nav-link>
            @endcan

            @can('viewRespostas', App\Models\PesquisaSatisfacao::class)
                <x-responsive-nav-link :href="route('pesquisa-satisfacao.resultados')" :active="request()->routeIs('pesquisa-satisfacao.resultados')" wire:navigate>
                    {{ __('Resultados da Pesquisa') }}
                </x-responsive-nav-link>
            @endcan

            @can('viewAny', App\Models\TipoEquipamento::class)
                <x-responsive-nav-link :href="route('tipos-equipamento.index')" :active="request()->routeIs('tipos-equipamento.*')" wire:navigate>
                    {{ __('Tipos') }}
                </x-responsive-nav-link>
            @endcan

            @auth
                @if ($this->podeVerVagas())
                    <x-responsive-nav-link :href="route('vagas.index')" :active="request()->routeIs('vagas.*')" wire:navigate>
                        {{ __('Vagas') }}
                    </x-responsive-nav-link>
                @endif

                @if ($this->podeVerDesligamentos())
                    <x-responsive-nav-link :href="route('desligamentos.index')" :active="request()->routeIs('desligamentos.*')" wire:navigate>
                        {{ __('Desligamentos') }}
                    </x-responsive-nav-link>
                @endif

                @can('viewAny', App\Models\User::class)
                    <x-responsive-nav-link :href="route('usuarios.index')" :active="request()->routeIs('usuarios.*')" wire:navigate>
                        {{ __('Usuários') }}
                    </x-responsive-nav-link>
                @endcan
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="border-t border-slate-100 pb-1 pt-4">
            <div class="flex items-center gap-3 px-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700"
                      x-data="{{ json_encode(['name' => auth()->user()->name]) }}"
                      x-text="name.split(' ').map(n => n[0]).slice(0,2).join('').toUpperCase()"
                      x-on:profile-updated.window="name = $event.detail.name"
                      aria-hidden="true"></span>
                <div>
                    <div class="text-base font-semibold text-slate-800" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                    <div class="text-sm text-slate-500">{{ auth()->user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1 px-3">
                <x-responsive-nav-link :href="route('profile')" wire:navigate>
                    {{ __('Perfil') }}
                </x-responsive-nav-link>

                @can('viewAny', App\Models\VagaStatusSeletivo::class)
                    <x-responsive-nav-link :href="route('vagas.status-seletivo')" wire:navigate>
                        {{ __('Etapas Seletivas') }}
                    </x-responsive-nav-link>
                @endcan

                <!-- Authentication -->
                <button wire:click="logout" class="w-full text-start">
                    <x-responsive-nav-link>
                        {{ __('Sair') }}
                    </x-responsive-nav-link>
                </button>
            </div>
        </div>
    </div>
</nav>
