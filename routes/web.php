<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Ativos\EquipamentoIndex;
use App\Livewire\Ativos\EquipamentoForm;
use App\Livewire\Licencas\LicencaIndex;
use App\Livewire\Licencas\LicencaForm;
use App\Livewire\Chips\ChipIndex;
use App\Livewire\Chips\ChipForm;
use App\Livewire\Tipos\TipoEquipamentoManager;
use App\Livewire\Vagas\VagaIndex;
use App\Livewire\Vagas\VagaForm;
use App\Livewire\Vagas\CandidaturaIndex;
use App\Livewire\Vagas\VagaStatusSeletivoManager;
use App\Livewire\Desligamentos\DesligamentoIndex;
use App\Livewire\Desligamentos\DesligamentoForm;
use App\Livewire\Usuarios\UsuarioIndex;
use App\Livewire\Usuarios\UsuarioForm;
use App\Livewire\Satisfacao\PesquisaSatisfacaoForm;
use App\Livewire\Satisfacao\PesquisaSatisfacaoResultados;
use App\Http\Controllers\CandidaturaCurriculoController;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'twofactor'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth', 'twofactor'])
    ->name('profile');

require __DIR__ . '/auth.php';

// Demo isolada: acesso rápido por perfil e "recomeçar" (só existem com DEMO_ISOLADO).
if (config('demo.isolado')) {
    Route::post('/demo/entrar/{perfil}', [\App\Http\Controllers\DemoController::class, 'entrar'])
        ->middleware(['guest', 'throttle:20,1'])->name('demo.entrar');
    Route::post('/demo/recomecar', [\App\Http\Controllers\DemoController::class, 'recomecar'])
        ->middleware('throttle:20,1')->name('demo.recomecar');
}

Route::middleware(['auth', 'verified', 'twofactor'])->group(function () {

    // Módulo 1 — Ativos de TI
    Route::get('/equipamentos', EquipamentoIndex::class)->name('equipamentos.index');
    Route::get('/equipamentos/create', EquipamentoForm::class)->name('equipamentos.create');
    Route::get('/equipamentos/{equipamento}/edit', EquipamentoForm::class)->name('equipamentos.edit');

    Route::get('/licencas', LicencaIndex::class)->name('licencas.index');
    Route::get('/licencas/create', LicencaForm::class)->name('licencas.create');
    Route::get('/licencas/{licenca}/edit', LicencaForm::class)->name('licencas.edit');

    Route::get('/chips', ChipIndex::class)->name('chips.index');
    Route::get('/chips/create', ChipForm::class)->name('chips.create');
    Route::get('/chips/{chip}/edit', ChipForm::class)->name('chips.edit');

    Route::get('/tipos-equipamento', TipoEquipamentoManager::class)->name('tipos-equipamento.index');

    // Módulo 2 — Gestão de Vagas
    Route::get('/vagas', VagaIndex::class)->name('vagas.index');
    Route::get('/vagas/create', VagaForm::class)->name('vagas.create');
    Route::get('/vagas/{vaga}/edit', VagaForm::class)->name('vagas.edit');
    Route::get('/vagas/{vaga}/candidaturas', CandidaturaIndex::class)->name('vagas.candidaturas');
    Route::get('/candidaturas/{candidatura}/curriculo', CandidaturaCurriculoController::class)->name('candidaturas.curriculo');
    Route::get('/vagas-status-seletivo', VagaStatusSeletivoManager::class)->name('vagas.status-seletivo');

    // Módulo 3 — Desligamento Seguro
    Route::get('/desligamentos', DesligamentoIndex::class)->name('desligamentos.index');
    Route::get('/desligamentos/create', DesligamentoForm::class)->name('desligamentos.create');
    Route::get('/desligamentos/{desligamento}', DesligamentoForm::class)->name('desligamentos.show');

    // Administração — Usuários (somente Admin TI, ver UsuarioPolicy)
    Route::get('/usuarios', UsuarioIndex::class)->name('usuarios.index');
    Route::get('/usuarios/create', UsuarioForm::class)->name('usuarios.create');
    Route::get('/usuarios/{usuario}/edit', UsuarioForm::class)->name('usuarios.edit');

    // Satisfação do usuário (objetivo específico c): responder é aberto a
    // qualquer autenticado; resultados só Admin TI (ver PesquisaSatisfacaoPolicy).
    // A rota de resultados vem antes para não ser capturada por nenhum curinga.
    Route::get('/pesquisa-satisfacao/resultados', PesquisaSatisfacaoResultados::class)->name('pesquisa-satisfacao.resultados');
    Route::get('/pesquisa-satisfacao', PesquisaSatisfacaoForm::class)->name('pesquisa-satisfacao.index');
});
