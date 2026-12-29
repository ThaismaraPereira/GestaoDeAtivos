<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

{{--
Barra lateral de navegação — substitui o menu horizontal antigo.
Desktop: fixa à esquerda, agrupada por seções.
Mobile: gaveta (drawer) acessível via botão hamburger.
--}}

@php
    use App\Support\Roles;

    $user = auth()->user();

    $navSections = [
        [
            'label' => 'Visão geral',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'href' => route('dashboard'),
                    'icon' => 'home',
                    'active' => request()->routeIs('dashboard'),
                    'can' => true,
                ],
            ],
        ],
        [
            'label' => 'Ativos de TI',
            'items' => [
                [
                    'label' => 'Equipamentos',
                    'href' => route('equipamentos.index'),
                    'icon' => 'monitor',
                    'active' => request()->routeIs('equipamentos.*'),
                    'can' => auth()->user()->can('viewAny', App\Models\Equipamento::class),
                ],
                [
                    'label' => 'Licenças',
                    'href' => route('licencas.index'),
                    'icon' => 'key',
                    'active' => request()->routeIs('licencas.*'),
                    'can' => auth()->user()->can('viewAny', App\Models\Licenca::class),
                ],
                [
                    'label' => 'Chips',
                    'href' => route('chips.index'),
                    'icon' => 'device-mobile',
                    'active' => request()->routeIs('chips.*'),
                    'can' => auth()->user()->can('viewAny', App\Models\Chip::class),
                ],
                [
                    'label' => 'Tipos',
                    'href' => route('tipos-equipamento.index'),
                    'icon' => 'tag',
                    'active' => request()->routeIs('tipos-equipamento.*'),
                    'can' => auth()->user()->can('viewAny', App\Models\TipoEquipamento::class),
                ],
            ],
        ],
        [
            'label' => 'Pessoas',
            'items' => [
                [
                    'label' => 'Vagas',
                    'href' => route('vagas.index'),
                    'icon' => 'briefcase',
                    'active' => request()->routeIs('vagas.*'),
                    'can' => auth()->user()->hasAnyRole(Roles::MODULO_VAGAS),
                ],
                [
                    'label' => 'Desligamentos',
                    'href' => route('desligamentos.index'),
                    'icon' => 'user-minus',
                    'active' => request()->routeIs('desligamentos.*'),
                    'can' => auth()->user()->hasAnyRole([
                        Roles::AUTORIDADE, Roles::GESTOR, Roles::RH_PRINCIPAL,
                        Roles::RH_SECUNDARIO, Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP,
                    ]),
                ],
            ],
        ],
        [
            'label' => 'Administração',
            'items' => [
                [
                    'label' => 'Usuários',
                    'href' => route('usuarios.index'),
                    'icon' => 'users',
                    'active' => request()->routeIs('usuarios.*'),
                    'can' => auth()->user()->can('viewAny', App\Models\User::class),
                ],
                [
                    'label' => 'Resultados',
                    'href' => route('pesquisa-satisfacao.resultados'),
                    'icon' => 'chart-bar',
                    'active' => request()->routeIs('pesquisa-satisfacao.resultados'),
                    'can' => auth()->user()->can('viewRespostas', App\Models\PesquisaSatisfacao::class),
                ],
            ],
        ],
    ];

    // Link de pesquisa de satisfação — disponível para quem pode responder
    $podeSatisfacao = auth()->user()->can('responder', App\Models\PesquisaSatisfacao::class);
    $satisfacaoHref = route('pesquisa-satisfacao.index');
    $satisfacaoActive = request()->routeIs('pesquisa-satisfacao.index');

    $iniciais = collect(preg_split('/\s+/', trim($user->name)))->filter()->take(2)->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))->join('');
@endphp

<div x-data="{ open: false }" x-on:keydown.escape.window="open = false">
{{-- Desktop sidebar --}}
<aside data-tema-fixo class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-40 lg:flex lg:w-64 lg:flex-col lg:border-r lg:border-stone-800 lg:bg-brand-950">
    {{-- Logo --}}
    <div class="flex h-16 shrink-0 items-center gap-2.5 px-6 border-b border-stone-800">
        <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5" aria-label="Ir para Dashboard">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-brand-800 text-white" aria-hidden="true">
                <x-application-logo class="h-5 w-5" />
            </span>
            <span class="text-sm font-bold tracking-tight text-stone-100">Gestão de Ativos <span class="font-mono text-xs text-brand-300">TI</span></span>
        </a>
    </div>

    {{-- Navegação --}}
    <nav class="flex-1 overflow-y-auto px-3 py-2.5 space-y-3" aria-label="Navegação principal">
        @foreach ($navSections as $section)
            @php
                $visibleItems = collect($section['items'])->filter(fn($item) => $item['can']);
            @endphp
            @if ($visibleItems->isNotEmpty())
                <div>
                    <p class="px-3 mb-1 font-mono text-[10px] font-semibold uppercase tracking-widest text-stone-500">{{ $section['label'] }}</p>
                    <ul class="space-y-0.5">
                        @foreach ($visibleItems as $item)
                            @php
                                $isActive = $item['active'];
                                $itemClasses = $isActive
                                    ? 'border-l-[3px] border-l-amber-400 bg-transparent pl-[10px] text-white font-semibold'
                                    : 'border-l-[3px] border-l-transparent text-stone-300 font-medium hover:bg-stone-900 hover:text-stone-100 hover:border-l-stone-600';
                            @endphp
                            <li>
                                <a href="{{ $item['href'] }}" wire:navigate
                                   class="flex items-center gap-2.5 py-1.5 text-sm transition {{ $itemClasses }}"
                                   @if ($isActive) aria-current="page" @endif>
                                    <x-icon :name="$item['icon']" class="h-4 w-4 shrink-0 {{ $isActive ? 'text-amber-400' : 'text-stone-500' }}" />
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endforeach

        {{-- Pesquisa de satisfação (link separado, disponível para todos que podem responder) --}}
        @if ($podeSatisfacao)
            <div>
                <p class="px-3 mb-1 font-mono text-[10px] font-semibold uppercase tracking-widest text-stone-500">Pesquisa de satisfação</p>
                <ul class="space-y-0.5">
                    <li>
                        <a href="{{ $satisfacaoHref }}" wire:navigate
                           class="flex items-center gap-2.5 border-l-[3px] py-1.5 text-sm transition {{ $satisfacaoActive ? 'border-l-amber-400 bg-transparent pl-[10px] text-white font-semibold' : 'border-l-transparent text-stone-300 font-medium hover:bg-stone-900 hover:text-stone-100 hover:border-l-stone-600' }}"
                           @if ($satisfacaoActive) aria-current="page" @endif>
                            <x-icon name="star" class="h-4 w-4 shrink-0 {{ $satisfacaoActive ? 'text-amber-400' : 'text-stone-500' }}" />
                            Pesquisa de satisfação
                        </a>
                    </li>
                </ul>
            </div>
        @endif
    </nav>

    {{-- Usuário no rodapé da sidebar --}}
    <div class="shrink-0 border-t border-stone-800 p-2.5">
        <div class="flex items-center gap-2 rounded-md px-3 py-1.5">
            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-800 text-[10px] font-semibold text-brand-200" aria-hidden="true">
                {{ $iniciais }}
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-xs font-medium text-stone-300">{{ $user->name }}</p>
                <p class="truncate text-[11px] text-stone-500">{{ $user->email }}</p>
            </div>
        </div>
        <div class="mt-1 flex items-center gap-0.5">
            <a href="{{ route('profile') }}" wire:navigate
               class="flex items-center gap-1.5 rounded-md px-2 py-1 text-xs text-stone-400 transition hover:bg-stone-900 hover:text-stone-200"
               title="Perfil">
                <x-icon name="pencil" class="h-3.5 w-3.5 text-stone-500" />
                <span class="sr-only">Perfil</span>
            </a>
            @can('viewAny', App\Models\VagaStatusSeletivo::class)
            <a href="{{ route('vagas.status-seletivo') }}" wire:navigate
               class="flex items-center gap-1.5 rounded-md px-2 py-1 text-xs text-stone-400 transition hover:bg-stone-900 hover:text-stone-200"
               title="Etapas Seletivas">
                <x-icon name="clipboard-list" class="h-3.5 w-3.5 text-stone-500" />
                <span class="sr-only">Etapas Seletivas</span>
            </a>
            @endcan
            <x-botao-tema />
            <button type="button" wire:click="logout" class="flex items-center gap-1.5 rounded-md px-2 py-1 text-xs text-stone-400 transition hover:bg-stone-900 hover:text-stone-200" title="Sair">
                <x-icon name="log-out" class="h-3.5 w-3.5 text-stone-500" />
                <span class="sr-only">Sair</span>
            </button>
        </div>
    </div>
</aside>

{{-- Mobile: botão hamburger fixo + overlay gaveta --}}
{{-- Desktop spacer (empurra conteúdo para a direita da sidebar fixa) --}}
<div class="lg:pl-64">
    <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/80">
        <div class="flex h-14 items-center justify-between px-4 sm:px-6">
            <div class="flex items-center gap-3">
                {{-- Botão hamburger mobile --}}
                <button type="button" id="mobile-menu-button"
                        aria-label="Abrir menu de navegação"
                        x-on:click="open = true"
                        x-bind:aria-expanded="open.toString()"
                        aria-controls="mobile-menu-panel"
                        class="inline-flex items-center justify-center rounded-md p-2 text-stone-400 transition hover:bg-stone-100 hover:text-stone-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400 focus-visible:ring-offset-2 lg:hidden">
                    <span class="sr-only">Abrir menu</span>
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                {{-- Brand mobile --}}
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2 lg:hidden" aria-label="Gestão de Ativos de TI — ir para Dashboard">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-brand-700 text-white" aria-hidden="true">
                        <x-application-logo class="h-4 w-4" />
                    </span>
                    <span class="text-sm font-bold tracking-tight text-stone-900">Gestão de Ativos</span>
                </a>
            </div>

            <div class="flex items-center gap-1">
                <livewire:notification-bell />

                {{-- Menu do usuário (desktop) --}}
                <div class="hidden lg:flex lg:items-center lg:gap-1">
                    <div class="flex items-center gap-2 rounded-md py-1 pl-1 pr-2 text-sm text-stone-600" aria-label="{{ $user->name }} — Menu do usuário">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700"
                              x-data="{{ json_encode(['name' => $user->name]) }}"
                              x-text="name.split(' ').map(n => n[0]).slice(0,2).join('').toUpperCase()"
                              x-on:profile-updated.window="name = $event.detail.name"
                              aria-hidden="true"></span>
                        <span class="font-medium text-stone-700"
                              x-data="{{ json_encode(['name' => $user->name]) }}"
                              x-text="name"
                              x-on:profile-updated.window="name = $event.detail.name"></span>
                        <svg class="h-4 w-4 text-stone-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- Mobile drawer --}}
    <div id="mobile-menu-panel"
         class="fixed inset-0 z-50 lg:hidden"
         x-show="open" x-cloak x-trap.inert.noscroll="open"
         role="dialog"
         aria-modal="true"
         aria-label="Menu de navegação">
        {{-- Overlay --}}
        <div id="mobile-menu-overlay" class="fixed inset-0 bg-stone-900/50" x-on:click="open = false" aria-hidden="true"></div>

        {{-- Painel da gaveta --}}
        <div id="mobile-menu-drawer" data-tema-fixo class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] flex-col bg-brand-950 shadow-xl">
            <div class="flex h-14 items-center justify-between px-4 border-b border-stone-800">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2" aria-label="Ir para Dashboard">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-brand-800 text-white" aria-hidden="true">
                        <x-application-logo class="h-4 w-4" />
                    </span>
                    <span class="text-sm font-bold tracking-tight text-stone-100">Gestão de Ativos <span class="font-mono text-xs text-brand-300">TI</span></span>
                </a>
                <button type="button" id="mobile-menu-close" aria-label="Fechar menu" x-on:click="open = false"
                        class="inline-flex items-center justify-center rounded-md p-2 text-stone-400 transition hover:bg-stone-900 hover:text-stone-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Links mobile --}}
            <nav class="flex-1 overflow-y-auto px-3 py-3 space-y-3" aria-label="Navegação mobile">
                @foreach ($navSections as $section)
                    @php
                        $visibleItems = collect($section['items'])->filter(fn($item) => $item['can']);
                    @endphp
                    @if ($visibleItems->isNotEmpty())
                        <div>
                            <p class="px-3 mb-1 font-mono text-[10px] font-semibold uppercase tracking-widest text-stone-500">{{ $section['label'] }}</p>
                            <ul class="space-y-0.5">
                                @foreach ($visibleItems as $item)
                                    <li>
                                        <a href="{{ $item['href'] }}" wire:navigate
                                           class="flex items-center gap-2.5 border-l-[3px] py-1.5 text-sm font-medium transition {{ $item['active'] ? 'border-l-amber-400 bg-transparent pl-[10px] text-white' : 'border-l-transparent text-stone-300 hover:bg-stone-900 hover:text-stone-100 hover:border-l-stone-600' }}">
                                            <x-icon :name="$item['icon']" class="h-4 w-4 shrink-0 {{ $item['active'] ? 'text-amber-400' : 'text-stone-500' }}" />
                                            {{ $item['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach

                @if ($podeSatisfacao)
                    <div>
                        <p class="px-3 mb-1 font-mono text-[10px] font-semibold uppercase tracking-widest text-stone-500">Pesquisa de satisfação</p>
                        <ul class="space-y-0.5">
                            <li>
                                <a href="{{ $satisfacaoHref }}" wire:navigate
                                   class="flex items-center gap-2.5 border-l-[3px] py-1.5 text-sm font-medium transition {{ $satisfacaoActive ? 'border-l-amber-400 bg-transparent pl-[10px] text-white' : 'border-l-transparent text-stone-300 hover:bg-stone-900 hover:text-stone-100 hover:border-l-stone-600' }}">
                                    <x-icon name="star" class="h-4 w-4 shrink-0 {{ $satisfacaoActive ? 'text-amber-400' : 'text-stone-500' }}" />
                                    Pesquisa de satisfação
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif
            </nav>

            {{-- Rodapé mobile --}}
            <div class="shrink-0 border-t border-stone-800 p-3">
                <div class="flex items-center gap-2.5 mb-2">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-800 text-xs font-semibold text-brand-200" aria-hidden="true">
                        {{ $iniciais }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-stone-300">{{ $user->name }}</p>
                        <p class="truncate text-[11px] text-stone-500">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    <a href="{{ route('profile') }}" wire:navigate
                       class="flex items-center gap-1 rounded-md px-2 py-1 text-xs text-stone-400 transition hover:bg-stone-900 hover:text-stone-200">
                        <x-icon name="pencil" class="h-3.5 w-3.5 text-stone-500" />
                        <span class="sr-only">Perfil</span>
                    </a>
                    @can('viewAny', App\Models\VagaStatusSeletivo::class)
                    <a href="{{ route('vagas.status-seletivo') }}" wire:navigate
                       class="flex items-center gap-1 rounded-md px-2 py-1 text-xs text-stone-400 transition hover:bg-stone-900 hover:text-stone-200">
                        <x-icon name="clipboard-list" class="h-3.5 w-3.5 text-stone-500" />
                        <span class="sr-only">Etapas Seletivas</span>
                    </a>
                    @endcan
                    <x-botao-tema />
                    <button type="button" wire:click="logout" class="flex items-center gap-1 rounded-md px-2 py-1 text-xs text-stone-400 transition hover:bg-stone-900 hover:text-stone-200">
                        <x-icon name="log-out" class="h-3.5 w-3.5 text-stone-500" />
                        <span class="sr-only">Sair</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
