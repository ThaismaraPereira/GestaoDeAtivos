<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Módulo 1 — alerta diário de garantias e licenças vencendo em 30 dias
Schedule::command('ativos:alertar-vencimentos')->dailyAt('08:00');

// Módulo 2 — processa as transições automáticas de status de vagas/candidaturas
Schedule::command('vagas:processar-status')->hourly();

// Módulo 3 — RF24: executa revogações de acesso agendadas cujo horário já chegou
Schedule::command('desligamentos:processar')->everyFiveMinutes();

// LGPD — anonimiza candidaturas encerradas há mais de 12 meses (limitação de retenção)
Schedule::command('lgpd:anonimizar-candidaturas')->monthly();

// RNF06 — backup diário do banco de dados (retém os últimos 30 dias por padrão)
Schedule::command('backup:banco-dados')->dailyAt('02:00');

// Ambiente de demonstração (ativos.locuscode.tech) — reseta o banco a cada
// hora para limitar a sujeira de testes de visitantes; nunca roda fora do
// ambiente "demo" (guarda dupla: aqui e dentro do próprio comando).
if (app()->environment('demo')) {
    Schedule::command('demo:reset')->hourly();
}

// Demo isolada: remove cópias SQLite de visitantes inativos.
if (config('demo.isolado')) {
    Schedule::command('demo:limpar')->everyFifteenMinutes();
}
