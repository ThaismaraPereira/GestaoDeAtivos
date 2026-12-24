<?php

use App\Livewire\Forms\LoginForm;
use App\Notifications\TwoFactorCodeNotification;
use App\Services\DispositivoConfiavelService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $user = Auth::user();

        // Perfis sensíveis (Admin TI, Admin TI Backup, Autoridade, RH Principal)
        // precisam confirmar um segundo fator antes de acessar o sistema
        // (RNF03, obrigatório — não opcional). Se este navegador já foi
        // marcado como confiável em uma verificação anterior (dentro dos
        // últimos 30 dias), pulamos o desafio para reduzir a fricção sem
        // abrir mão da exigência de segurança.
        if ($user->precisaDeSegundoFator()) {
            if (DispositivoConfiavelService::estaConfiavel($user)) {
                session(['two_factor_verified' => true]);
                $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
                return;
            }

            session(['two_factor_verified' => false]);

            $codigo = (string) random_int(100000, 999999);
            Cache::put("2fa_code_{$user->id}", $codigo, now()->addMinutes(10));
            $user->notify(new TwoFactorCodeNotification($codigo));

            $this->redirect(route('2fa.challenge'), navigate: true);
            return;
        }

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    @if (config('demo.isolado'))
        {{-- Demo isolada: sem login real; o visitante escolhe o perfil e troca depois pela faixa. --}}
        <x-demo-acesso />
    @else
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-stone-900">Bem-vindo de volta</h1>
        <p class="mt-1.5 text-sm text-stone-500">Entre com suas credenciais para acessar o sistema.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form wire:submit="login" class="space-y-5">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input wire:model="form.email" id="email" type="email" name="email" required autofocus autocomplete="username" placeholder="voce@empresa.com" />
            <x-input-error :messages="$errors->get('form.email')" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Senha')" class="mb-1.5" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-brand-600 hover:text-brand-800" href="{{ route('password.request') }}" wire:navigate>
                        {{ __('Esqueceu a senha?') }}
                    </a>
                @endif
            </div>

            <x-text-input wire:model="form.password" id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />

            <x-input-error :messages="$errors->get('form.password')" />
        </div>

        <!-- Remember Me -->
        <label for="remember" class="flex items-center gap-2">
            <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-stone-300 text-brand-600 shadow-sm focus:ring-brand-500/40" name="remember">
            <span class="text-sm text-stone-600">{{ __('Lembrar de mim') }}</span>
        </label>

        <x-primary-button class="w-full justify-center py-3">
            {{ __('Entrar') }}
        </x-primary-button>
    </form>
    @endif
</div>
