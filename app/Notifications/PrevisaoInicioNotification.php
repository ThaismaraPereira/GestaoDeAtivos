<?php

namespace App\Notifications;

use App\Models\Vaga;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** RF16: no dia da previsão de início, o sistema notifica o RH pra confirmar ou reagendar. */
class PrevisaoInicioNotification extends Notification
{
    use Queueable;

    public function __construct(protected Vaga $vaga) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Hoje é o início previsto — {$this->vaga->titulo}")
            ->greeting("Olá, {$notifiable->name}!")
            ->line("A previsão de início do candidato aprovado para a vaga \"{$this->vaga->titulo}\" é hoje ({$this->vaga->previsao_inicio->format('d/m/Y')}).")
            ->line('Confirme o início do colaborador ou registre um reagendamento com justificativa.')
            ->action('Acessar a vaga', route('vagas.index'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'vaga_id' => $this->vaga->id,
            'titulo' => $this->vaga->titulo,
            'previsao_inicio' => $this->vaga->previsao_inicio->format('Y-m-d'),
        ];
    }
}
