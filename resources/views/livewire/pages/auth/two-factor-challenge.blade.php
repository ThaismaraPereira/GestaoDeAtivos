<?php

use App\Livewire\Actions\Logout;
use App\Notifications\TwoFactorCodeNotification;
use App\Services\DispositivoConfiavelService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $codigo = '';

    public bool $confiarNesteDispositivo = false;

    public function mount(): void
    {
        if (! Auth::check()) {
            $this->redirect(route('login'), navigate: true);
        }
    }

    public function verificar(): void
    {
        $this->validate(['codigo' => 'required|digits:6']);

        $user = Auth::user();
        $chave = "2fa_code_{$user->id}";
        $limite = "2fa_tentativas_{$user->id}";

        // Código de 6 dígitos: sem limite, cabe força bruta dentro dos 10 min
        // de validade. Após 5 erros o código é descartado e é preciso pedir outro.
        if (RateLimiter::tooManyAttempts($limite, 5)) {
            Cache::forget($chave);
            throw ValidationException::withMessages(['codigo' => 'Muitas tentativas. Solicite um novo código.']);
        }

        $codigoValido = Cache::get($chave);

        if (! $codigoValido || ! hash_equals($codigoValido, $this->codigo)) {
            RateLimiter::hit($limite, 600);
            throw ValidationException::withMessages(['codigo' => 'Código inválido ou expirado.']);
        }

        Cache::forget($chave);
        RateLimiter::clear($limite);
        session()->regenerate();
        session(['two_factor_verified' => true]);

        if ($this->confiarNesteDispositivo) {
            DispositivoConfiavelService::confiar($user);
        }

        $this->redirect(route('dashboard'), navigate: true);
    }

    public function reenviar(): void
    {
        $user = Auth::user();

        // Evita spam de e-mail: no máximo 3 reenvios a cada 10 minutos.
        if (! RateLimiter::attempt("2fa_reenvio_{$user->id}", 3, fn () => true, 600)) {
            session()->flash('status', 'Aguarde alguns minutos antes de pedir outro código.');
            return;
        }

        $codigo = (string) random_int(100000, 999999);
        Cache::put("2fa_code_{$user->id}", $codigo, now()->addMinutes(10));
        RateLimiter::clear("2fa_tentativas_{$user->id}");
        $user->notify(new TwoFactorCodeNotification($codigo));

        session()->flash('status', 'Um novo código foi enviado para o seu e-mail.');
    }

    // Permite sair da tela de desafio sem completar o 2FA — ex.: para tentar
    // login com outra conta. Não é uma brecha de segurança: só desloga o
    // usuário atual (que ainda não passou pelo 2FA) e volta pro /login.
    public function sair(Logout $logout): void
    {
        $logout();

        $this->redirect(route('login'), navigate: true);
    }
}; ?>

<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Verificação em duas etapas</h1>
        <p class="mt-1.5 text-sm text-slate-500">
            Este perfil exige uma camada extra de segurança. Enviamos um código para o seu e-mail — digite-o abaixo para continuar.
        </p>
    </div>

    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form wire:submit="verificar" class="space-y-5">
        <div>
            <x-input-label for="codigo" value="Código de verificação" />
            <x-text-input wire:model="codigo" id="codigo" class="tracking-[0.5em] text-center text-lg font-semibold" type="text" inputmode="numeric" maxlength="6" autofocus autocomplete="one-time-code" placeholder="——————" />
            <x-input-error :messages="$errors->get('codigo')" />
        </div>

        <label for="confiarNesteDispositivo" class="flex items-center gap-2">
            <input wire:model="confiarNesteDispositivo" id="confiarNesteDispositivo" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500/40">
            <span class="text-sm text-slate-600">Confiar neste dispositivo por 30 dias</span>
        </label>

        <div class="flex items-center justify-between">
            <button type="button" wire:click="reenviar" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                Reenviar código
            </button>

            <x-primary-button>Verificar</x-primary-button>
        </div>
    </form>

    <button type="button" wire:click="sair" class="mt-6 text-sm font-medium text-slate-500 hover:text-slate-700">
        &larr; Sair e usar outra conta
    </button>
</div>
