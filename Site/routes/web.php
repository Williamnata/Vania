<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrcamentoController;
use Illuminate\Support\Facades\Route;

// Site público
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/buscar', [CategoriaController::class, 'search'])->name('produtos.buscar');
Route::get('/categorias/{categoria:slug}', [CategoriaController::class, 'show'])->name('categorias.show');
Route::post('/orcamentos', [OrcamentoController::class, 'store'])->middleware('throttle:10,1')->name('orcamentos.store');

// Login do administrador
Route::get('/entrar', [LoginController::class, 'form'])->name('login');
Route::post('/entrar', [LoginController::class, 'entrar'])->middleware('throttle:5,1')->name('login.entrar');
Route::post('/sair', [LoginController::class, 'sair'])->name('logout');

// Painel administrativo
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('banners', Admin\BannerController::class)->except('show');
    Route::resource('categorias', Admin\CategoriaController::class)->except('show');
    Route::resource('produtos', Admin\ProdutoController::class)->except('show');
    Route::resource('orcamentos', Admin\OrcamentoController::class)->only(['index', 'show', 'destroy']);
    Route::get('configuracoes', [Admin\ConfiguracaoController::class, 'edit'])->name('configuracoes.edit');
    Route::put('configuracoes', [Admin\ConfiguracaoController::class, 'update'])->name('configuracoes.update');
});
