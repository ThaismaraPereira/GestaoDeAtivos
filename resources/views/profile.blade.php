<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-stone-900 leading-tight">
            {{ __('Perfil') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white border border-stone-200 rounded-md">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white border border-stone-200 rounded-md">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            @if (auth()->user()->precisaDeSegundoFator())
                <div class="p-4 sm:p-8 bg-white border border-stone-200 rounded-md">
                    <div class="max-w-xl">
                        <livewire:profile.trusted-devices />
                    </div>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white border border-red-200 rounded-md">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
