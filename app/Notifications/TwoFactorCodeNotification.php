<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorCodeNotification extends Notification
{
    use Queueable;

    public function __construct(protected string $codigo) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Seu código de verificação')
            ->greeting("Olá, {$notifiable->name}!")
            ->line('Use o código abaixo para concluir seu login:')
            ->line("**{$this->codigo}**")
            ->line('Este código expira em 10 minutos.')
            ->line('Se você não tentou fazer login, ignore este e-mail.');
    }
}
