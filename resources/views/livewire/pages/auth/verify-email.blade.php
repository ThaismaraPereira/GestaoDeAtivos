<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-stone-900">Confirme seu e-mail</h1>
        <p class="mt-1.5 text-sm text-stone-500">
            {{ __('Antes de começar, confirme seu endereço de e-mail clicando no link que acabamos de enviar. Se não recebeu, podemos enviar novamente.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ __('Um novo link de verificação foi enviado para o e-mail cadastrado.') }}
        </div>
    @endif

    <div class="flex items-center justify-between">
        <x-primary-button wire:click="sendVerification">
            {{ __('Reenviar e-mail') }}
        </x-primary-button>

        <button wire:click="logout" type="submit" class="text-sm font-medium text-stone-500 hover:text-stone-700">
            {{ __('Sair') }}
        </button>
    </div>
</div>
