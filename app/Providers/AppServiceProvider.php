<?php

namespace App\Providers;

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
    }
}
