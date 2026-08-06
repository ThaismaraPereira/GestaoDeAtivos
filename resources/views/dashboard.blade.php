<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        <p class="mt-1 text-sm text-slate-500">Visão geral dos ativos e processos de TI.</p>
    </x-slot>

    <livewire:dashboard-stats />
</x-app-layout>
