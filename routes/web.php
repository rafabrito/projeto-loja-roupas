<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'index']);
Route::get('/produtos/{id}', [SiteController::class, 'show'])->name('produto.show');
Route::get('/busca', [SiteController::class, 'busca']);

// Route::get('/', function () {
//     return view('site.home');
// });
