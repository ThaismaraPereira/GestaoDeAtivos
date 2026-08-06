<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationBell extends Component
{
    public function marcarComoLida(string $id): void
    {
        $notificacao = Auth::user()->notifications()->findOrFail($id);
        $notificacao->markAsRead();
    }

    public function marcarTodasComoLidas(): void
    {
        Auth::user()->unreadNotifications->markAsRead();
    }

    public function render()
    {
        $notificacoes = Auth::user()
            ->notifications()
            ->latest()
            ->limit(10)
            ->get();

        $naoLidas = Auth::user()->unreadNotifications->count();

        return view('livewire.notification-bell', compact('notificacoes', 'naoLidas'));
    }
}
