<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PratoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProfileController;

// =========================================================================
// 1. ÁREA DO CLIENTE (PÚBLICA E AUTENTICADA)
// =========================================================================

// Página inicial que exibe o cardápio
Route::get('/', [PratoController::class, 'cardapioPublico'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::post('/fazer-pedido', [PedidoController::class, 'storeReal'])->name('cliente.pedido.store');
    
    // Corrigido para bater com o nome 'meusPedidos' que usamos nos botões do menu superior
    Route::get('/meus-pedidos', [PedidoController::class, 'meusPedidos'])->name('meusPedidos');

    // Configurações de perfil nativas do Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// =========================================================================
// 2. ROTA DA DASHBOARD PROTEGIDA (APENAS ADMINISTRADOR)
// =========================================================================
// Adicionado o middleware 'admin' para impedir a entrada de clientes comuns
Route::get('/dashboard', [PedidoController::class, 'index'])
    ->middleware(['auth', 'verified', 'admin'])
    ->name('dashboard');


// =========================================================================
// 3. ÁREA DE GERENCIAMENTO (SÓ ADMINISTRADOR)
// =========================================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('pratos', PratoController::class);
    Route::resource('categorias', CategoriaController::class);
    Route::resource('pedidos', PedidoController::class);
    Route::patch('/pedidos/{pedido}/status', [PedidoController::class, 'updateStatus'])->name('pedidos.updateStatus');
});

// Arquivo de autenticação padrão do Breeze
require __DIR__.'/auth.php';