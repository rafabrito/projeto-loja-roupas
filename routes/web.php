<?php

use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\BuscaController;
use App\Http\Controllers\CarrinhoController;
use Illuminate\Support\Facades\Route;

// Rotas loja de produtos
Route::get('/', [ProdutoController::class, 'index'])->name('produto.index');
Route::get('/home', [ProdutoController::class, 'home'])->name('produto.home');
Route::get('/produtos/{id}', [ProdutoController::class, 'show'])->name('produto.show');
Route::get('/produtos/{id}/variantes', [ProdutoController::class, 'variantesPorCor'])->name('produto.variantes');

Route::get('/carrinho', [CarrinhoController::class, 'index'])->name('carrinho.index');

Route::get('/busca', [BuscaController::class, 'busca']);

Route::get('/login', function() {
    return view('site.pages.login');
});