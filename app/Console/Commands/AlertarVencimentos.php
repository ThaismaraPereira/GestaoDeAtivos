<?php

namespace App\Console\Commands;

use App\Models\Chip;
use App\Models\Equipamento;
use App\Models\Licenca;
use App\Models\User;
use App\Notifications\VencimentoProximoNotification;
use App\Support\Roles;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AlertarVencimentos extends Command
{
    protected $signature = 'ativos:alertar-vencimentos';

    protected $description = 'Verifica garantias, licenças e fidelidades de chip que vencem nos próximos 30 dias e notifica os Admins de TI';

    public function handle(): int
    {
        $limite = now()->addDays(30);

        $equipamentos = Equipamento::whereNotNull('garantia_ate')
            ->whereBetween('garantia_ate', [now(), $limite])
            ->get();

        $licencas = Licenca::whereNotNull('validade')
            ->whereBetween('validade', [now(), $limite])
            ->get();

        // Fidelidade de chip terminando: avisa o Admin TI antes de a linha
        // ficar livre para cancelar sem multa (objetivo específico c).
        $chips = Chip::whereNotNull('fidelidade_ate')
            ->whereBetween('fidelidade_ate', [now()->startOfDay(), $limite])
            ->get();

        if ($equipamentos->isEmpty() && $licencas->isEmpty() && $chips->isEmpty()) {
            $this->info('Nenhum vencimento nos próximos 30 dias.');
            return self::SUCCESS;
        }

        $admins = User::role([Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP])->get();

        foreach ($equipamentos as $equipamento) {
            Log::info("Alerta: garantia do equipamento {$equipamento->patrimonio} vence em {$equipamento->garantia_ate->format('d/m/Y')}.");
        }

        foreach ($licencas as $licenca) {
            Log::info("Alerta: licença {$licenca->software} vence em {$licenca->validade->format('d/m/Y')}.");
        }

        foreach ($chips as $chip) {
            Log::info("Alerta: fidelidade do chip {$chip->numero} termina em {$chip->fidelidade_ate->format('d/m/Y')}.");
        }

        foreach ($admins as $admin) {
            $admin->notify(new VencimentoProximoNotification($equipamentos, $licencas, $chips));
        }

        $this->info("Alertas gerados: {$equipamentos->count()} equipamento(s), {$licencas->count()} licença(s), {$chips->count()} chip(s). Notificados {$admins->count()} administrador(es).");

        return self::SUCCESS;
    }
}
