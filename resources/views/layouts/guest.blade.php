<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-indigo-600 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
            Pular para o conteúdo
        </a>

        <div class="flex min-h-screen">
            {{-- Painel de marca --}}
            <div class="relative hidden w-full max-w-md flex-col justify-between overflow-hidden bg-slate-900 px-10 py-12 text-white lg:flex xl:max-w-lg">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-700 via-slate-900 to-slate-900"></div>
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-indigo-500/20 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-16 h-72 w-72 rounded-full bg-indigo-400/10 blur-3xl"></div>

                <div class="relative">
                    <a href="/" class="inline-flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20" aria-hidden="true">
                            <x-application-logo class="h-6 w-6 text-white" />
                        </span>
                        <span class="text-lg font-semibold tracking-tight">Gestão de Ativos de TI</span>
                    </a>
                </div>

                <div class="relative space-y-6">
                    <h1 class="text-3xl font-bold leading-tight text-white">
                        Controle total do ciclo de vida dos ativos de TI.
                    </h1>
                    <p class="text-sm leading-relaxed text-indigo-100/80">
                        Equipamentos, licenças, chips, vagas e desligamentos em um só lugar — com trilha de auditoria e controle de acesso por perfil.
                    </p>

                    <ul class="space-y-3 pt-2 text-sm text-indigo-50/90">
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10" aria-hidden="true">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.4 7.4a1 1 0 01-1.4 0L3.3 9.5a1 1 0 111.4-1.4l3.9 3.9 6.7-6.7a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                            </span>
                            Gestão de equipamentos, licenças e chips
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10" aria-hidden="true">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.4 7.4a1 1 0 01-1.4 0L3.3 9.5a1 1 0 111.4-1.4l3.9 3.9 6.7-6.7a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                            </span>
                            Vagas e candidaturas com fluxo de aprovação
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10" aria-hidden="true">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.4 7.4a1 1 0 01-1.4 0L3.3 9.5a1 1 0 111.4-1.4l3.9 3.9 6.7-6.7a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                            </span>
                            Desligamento seguro com trilha de auditoria
                        </li>
                    </ul>
                </div>

                <p class="relative text-xs text-indigo-100/80">
                    &copy; {{ date('Y') }}
                    <a href="https://locuscode.tech" target="_blank" rel="noopener" class="text-indigo-100 underline underline-offset-2 hover:text-white">LocusCode</a>.
                    Todos os direitos reservados.
                </p>
            </div>

            {{-- Painel de conteúdo --}}
            <main id="main-content" class="flex w-full flex-1 flex-col items-center justify-center bg-slate-50 px-6 py-12">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white" aria-hidden="true">
                        <x-application-logo class="h-5 w-5" />
                    </span>
                    <span class="text-base font-semibold text-slate-900">Gestão de Ativos de TI</span>
                </div>

                <div class="w-full max-w-sm">
                    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
