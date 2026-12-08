<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'index']);
Route::get('/search', [SiteController::class, 'search']);

// Route::get('/', function () {
//     return view('site.home');
// });
