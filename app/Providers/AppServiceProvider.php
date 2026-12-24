<?php

namespace App\Providers;

use App\Models\Equipamento;
use App\Observers\EquipamentoObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Em produção, força HTTPS em toda URL gerada (rotas, assets, e-mails)
        // — evita cookie de sessão e credenciais trafegando em texto plano
        // (STRIDE: Information Disclosure / Tampering em trânsito).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Objetivo específico (b): histórico de uso por colaborador. O
        // observer é o ponto único que fecha/abre atribuições quando o
        // responsável de um equipamento muda (tela, desligamento ou seeder).
        Equipamento::observe(EquipamentoObserver::class);
    }
}
