<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Favicon -->
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <meta name="theme-color" content="#f7f6f3">

        <!-- Fonts -->

        <!-- Scripts -->
        <x-tema-script />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-900 antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-brand-600 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
            Pular para o conteúdo
        </a>

        <div class="flex min-h-screen">
            {{-- Painel de marca — fundo brand-950 com textura de grade de pontos --}}
            <div data-tema-fixo class="relative hidden w-full max-w-md flex-col justify-between overflow-hidden bg-brand-950 px-10 py-12 text-white lg:flex xl:max-w-lg"
                 style="background-image: radial-gradient(rgba(255,255,255,0.08) 1px, transparent 1px); background-size: 16px 16px;">
                <div class="relative">
                    <a href="/" class="inline-flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-md bg-brand-800 ring-1 ring-brand-700" aria-hidden="true">
                            <x-application-logo class="h-6 w-6 text-white" />
                        </span>
                        <span class="text-lg font-bold tracking-tight text-white">Gestão de Ativos</span>
                    </a>
                </div>

                <div class="relative space-y-6">
                    {{-- Ilustração: etiqueta patrimonial grande --}}
                    <div class="flex items-center justify-center">
                        <div class="relative rounded-md border-2 border-brand-300 bg-brand-800 px-6 py-5"
                             style="width: 220px; height: 140px;">
                            {{-- Furo superior direito --}}
                            <div class="absolute -right-1.5 -top-1.5 h-4 w-4 rounded-full bg-brand-950"></div>
                            {{-- Código de barras --}}
                            <div class="mt-6 flex items-end gap-[3px]">
                                <div class="h-10 w-[6px] rounded-sm bg-amber-400"></div>
                                <div class="h-10 w-[6px] rounded-sm bg-amber-400"></div>
                                <div class="h-10 w-[6px] rounded-sm bg-amber-400"></div>
                                <div class="h-10 w-[6px] rounded-sm bg-amber-400"></div>
                                <div class="h-10 w-[6px] rounded-sm bg-amber-400"></div>
                                <div class="h-10 w-[3px] rounded-sm bg-amber-400"></div>
                                <div class="h-10 w-[6px] rounded-sm bg-amber-400"></div>
                                <div class="h-10 w-[6px] rounded-sm bg-amber-400"></div>
                            </div>
                            {{-- Linha inferior --}}
                            <div class="mt-3 h-[3px] w-3/4 rounded-sm bg-amber-400/60"></div>
                            {{-- Texto patrimônio --}}
                            <p class="mt-2 font-mono text-[10px] uppercase tracking-widest text-brand-200">PAT-000001</p>
                        </div>
                    </div>

                    <h1 class="text-3xl font-bold leading-tight text-white">
                        Controle total do ciclo de vida dos ativos de TI.
                    </h1>
                    <p class="text-sm leading-relaxed text-brand-100/80">
                        Equipamentos, licenças, chips, vagas e desligamentos em um só lugar — com trilha de auditoria e controle de acesso por perfil.
                    </p>

                    <ul class="space-y-3 pt-2 text-sm text-brand-50/90">
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-brand-800" aria-hidden="true">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.4 7.4a1 1 0 01-1.4 0L3.3 9.5a1 1 0 111.4-1.4l3.9 3.9 6.7-6.7a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                            </span>
                            Gestão de equipamentos, licenças e chips
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-brand-800" aria-hidden="true">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.4 7.4a1 1 0 01-1.4 0L3.3 9.5a1 1 0 111.4-1.4l3.9 3.9 6.7-6.7a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                            </span>
                            Vagas e candidaturas com fluxo de aprovação
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-brand-800" aria-hidden="true">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.4 7.4a1 1 0 01-1.4 0L3.3 9.5a1 1 0 111.4-1.4l3.9 3.9 6.7-6.7a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
                            </span>
                            Desligamento seguro com trilha de auditoria
                        </li>
                    </ul>
                </div>

                <p class="relative text-xs text-brand-100/80">
                    &copy; {{ date('Y') }}
                    <a href="https://locuscode.tech" target="_blank" rel="noopener" class="text-brand-100 underline underline-offset-2 hover:text-white">LocusCode</a>.
                    Todos os direitos reservados.
                </p>
            </div>

            {{-- Painel de conteúdo --}}
            <main id="main-content" class="flex w-full flex-1 flex-col items-center justify-center bg-stone-50 px-6 py-12">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-md bg-brand-700 text-white" aria-hidden="true">
                        <x-application-logo class="h-5 w-5" />
                    </span>
                    <span class="text-base font-bold tracking-tight text-stone-900">Gestão de Ativos</span>
                </div>

                <div class="w-full max-w-sm">
                    <div class="rounded-md border border-stone-200 bg-white p-8">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
