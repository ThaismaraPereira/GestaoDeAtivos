<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Cadastro público desativado: usuários são criados apenas pelo Admin TI
// em /usuarios (ver App\Livewire\Usuarios). Isso evita que qualquer pessoa
// crie uma conta no sistema (STRIDE: Spoofing / Elevação de Privilégio).

Route::middleware('guest')->group(function () {
    Volt::route('login', 'pages.auth.login')
        ->name('login');

    Volt::route('forgot-password', 'pages.auth.forgot-password')
        ->name('password.request');

    Volt::route('reset-password/{token}', 'pages.auth.reset-password')
        ->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Volt::route('verify-email', 'pages.auth.verify-email')
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Volt::route('confirm-password', 'pages.auth.confirm-password')
        ->name('password.confirm');

    // Desafio de 2FA — fora do middleware 'twofactor' para não gerar loop
    Volt::route('2fa/challenge', 'pages.auth.two-factor-challenge')
        ->name('2fa.challenge');
});
