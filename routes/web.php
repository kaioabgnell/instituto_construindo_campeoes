<?php

use App\Http\Controllers\Site\ContatoController;
use App\Http\Controllers\Site\DoeController;
use App\Http\Controllers\Site\EventoController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\NoticiaController;
use App\Http\Controllers\Site\PaginaController;
use App\Http\Controllers\Site\ProjetoController;
use App\Http\Controllers\Site\SitemapController;
use App\Http\Controllers\Site\SobreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sobre-nos', [SobreController::class, 'index'])->name('sobre');

Route::get('/noticias', [NoticiaController::class, 'index'])->name('noticias.index');
Route::get('/noticias/{noticia:slug}', [NoticiaController::class, 'show'])->name('noticias.show');

Route::get('/projetos', [ProjetoController::class, 'index'])->name('projetos.index');
Route::get('/projetos/{projeto:slug}', [ProjetoController::class, 'show'])->name('projetos.show');

Route::get('/eventos', [EventoController::class, 'index'])->name('eventos.index');
Route::get('/eventos/{evento:slug}', [EventoController::class, 'show'])->name('eventos.show');

Route::get('/contato', [ContatoController::class, 'index'])->name('contato.index');
Route::post('/contato', [ContatoController::class, 'store'])->name('contato.store')->middleware('throttle:5,10');

Route::get('/doe', [DoeController::class, 'index'])->name('doe');

Route::get('/politica-de-privacidade', [PaginaController::class, 'privacidade'])->name('privacidade');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
