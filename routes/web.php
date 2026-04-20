<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/servicos', [SiteController::class, 'servicos'])->name('servicos');
Route::get('/contato', [SiteController::class, 'contato'])->name('contato');
Route::post('/contato', [SiteController::class, 'enviarContato'])
    ->name('contato.enviar')
    ->middleware('throttle:5,1');

Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');
