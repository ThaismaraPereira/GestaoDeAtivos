<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class VencimentoProximoNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Collection $equipamentos,
        protected Collection $licencas,
        protected ?Collection $chips = null,
    ) {
        $this->chips ??= collect();
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Alerta: itens vencendo nos próximos 30 dias')
            ->greeting("Olá, {$notifiable->name}!")
            ->line('Os itens abaixo vencem nos próximos 30 dias:');

        foreach ($this->equipamentos as $equipamento) {
            $mail->line("Garantia — {$equipamento->patrimonio} ({$equipamento->marca} {$equipamento->modelo}): vence em {$equipamento->garantia_ate->format('d/m/Y')}");
        }

        foreach ($this->licencas as $licenca) {
            $mail->line("Licença — {$licenca->software}: vence em {$licenca->validade->format('d/m/Y')}");
        }

        foreach ($this->chips as $chip) {
            $mail->line("Chip — {$chip->numero} ({$chip->operadora}): fidelidade termina em {$chip->fidelidade_ate->format('d/m/Y')}");
        }

        return $mail->action('Acessar o sistema', route('dashboard'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'equipamentos' => $this->equipamentos->pluck('patrimonio'),
            'licencas'     => $this->licencas->pluck('software'),
            'chips'        => $this->chips->pluck('numero'),
        ];
    }
}
