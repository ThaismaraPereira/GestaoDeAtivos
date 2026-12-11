<?php

use App\Services\DispositivoConfiavelService;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public function dispositivos()
    {
        return Auth::user()->dispositivosConfiaveis()->latest()->get();
    }

    public function revogar(int $id): void
    {
        $dispositivo = Auth::user()->dispositivosConfiaveis()->findOrFail($id);

        DispositivoConfiavelService::revogar($dispositivo);

        session()->flash('sucesso', 'Dispositivo removido. Da próxima vez, o código de verificação será solicitado novamente nele.');
    }

    public function revogarTodos(): void
    {
        DispositivoConfiavelService::revogarTodos(Auth::user());

        session()->flash('sucesso', 'Todos os dispositivos confiáveis foram removidos.');
    }
}; ?>

<section>
    <header>
        <h2 class="text-lg font-medium text-stone-900">
            Dispositivos confiáveis
        </h2>

        <p class="mt-1 text-sm text-stone-600">
            O 2FA por e-mail é obrigatório para o seu perfil (RNF03). Navegadores marcados como confiáveis no desafio de verificação pulam esse passo por até 30 dias — remova um dispositivo aqui a qualquer momento para exigir o código nele novamente.
        </p>
    </header>

    @if (session('sucesso'))
        <div role="status" aria-live="polite" class="mt-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">{{ session('sucesso') }}</div>
    @endif

    <div class="mt-6 space-y-3">
        @forelse ($this->dispositivos() as $dispositivo)
            <div class="flex items-center justify-between rounded-md border border-stone-200 px-4 py-3">
                <div>
                    <p class="text-sm font-medium text-stone-700">{{ $dispositivo->user_agent ?? 'Dispositivo desconhecido' }}</p>
                    <p class="mt-0.5 text-xs text-stone-500">
                        Confiado em {{ $dispositivo->created_at->format('d/m/Y H:i') }}
                        · Expira em {{ $dispositivo->expira_em->format('d/m/Y') }}
                        @if ($dispositivo->ultimo_uso_em)
                            · Último uso {{ $dispositivo->ultimo_uso_em->diffForHumans() }}
                        @endif
                    </p>
                </div>
                <button type="button" wire:click="revogar({{ $dispositivo->id }})" wire:confirm="Remover este dispositivo confiável?" class="text-sm font-medium text-red-600 hover:text-red-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-1 rounded" aria-label="Remover dispositivo {{ $dispositivo->user_agent ?? 'desconhecido' }}">
                    Remover
                </button>
            </div>
        @empty
            <p class="text-sm text-stone-500">Nenhum dispositivo confiável cadastrado.</p>
        @endforelse
    </div>

    @if ($this->dispositivos()->isNotEmpty())
        <div class="mt-4">
            <button type="button" wire:click="revogarTodos" wire:confirm="Remover todos os dispositivos confiáveis? O código de verificação voltará a ser exigido em todos eles." class="text-sm font-medium text-red-600 hover:text-red-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-1 rounded" aria-label="Remover todos os dispositivos confiáveis">
                Remover todos os dispositivos
            </button>
        </div>
    @endif
</section>
