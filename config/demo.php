<?php

// Modo demonstração isolado: cada visitante recebe a própria cópia SQLite do
// banco de exemplo (criada a partir de um modelo pronto). Nada é compartilhado
// entre visitantes e a cópia é apagada após o tempo de inatividade.
return [
    'isolado' => (bool) env('DEMO_ISOLADO', false),
    'ttl_minutos' => (int) env('DEMO_TTL_MINUTOS', 120),
    'max_por_ip_hora' => (int) env('DEMO_MAX_POR_IP_HORA', 20),
    'template' => storage_path('demo/template.sqlite'),
    'pasta_visitantes' => storage_path('demo/visitantes'),
    // Perfis do acesso rápido na tela de login (e-mails do DemoDataSeeder).
    'perfis' => [
        'admin' => ['Admin TI', 'admin@exemplo.com.br'],
        'gestor' => ['Gestor', 'marcos.lima@exemplo.com.br'],
        'rh' => ['RH', 'camila.duarte@exemplo.com.br'],
        'colaborador' => ['Colaborador', 'colaborador@exemplo.com.br'],
    ],
];
