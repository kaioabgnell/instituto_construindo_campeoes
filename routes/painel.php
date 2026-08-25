<?php

use App\Http\Controllers\Painel\AuthController;
use App\Http\Controllers\Painel\BannerController;
use App\Http\Controllers\Painel\CategoriaController;
use App\Http\Controllers\Painel\ConfiguracaoController;
use App\Http\Controllers\Painel\ContaController;
use App\Http\Controllers\Painel\ContatoController;
use App\Http\Controllers\Painel\DashboardController;
use App\Http\Controllers\Painel\DepoimentoController;
use App\Http\Controllers\Painel\EventoController;
use App\Http\Controllers\Painel\GaleriaController;
use App\Http\Controllers\Painel\ImagemController;
use App\Http\Controllers\Painel\MembroEquipeController;
use App\Http\Controllers\Painel\NoticiaController;
use App\Http\Controllers\Painel\NumeroImpactoController;
use App\Http\Controllers\Painel\ProjetoController;
use App\Http\Controllers\Painel\TextoInstitucionalController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('painel.convidado');
Route::post('/login', [AuthController::class, 'autenticar'])->name('login.autenticar')->middleware(['painel.convidado', 'throttle:5,1']);

Route::middleware('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/conta', [ContaController::class, 'index'])->name('conta');
    Route::put('/conta/senha', [ContaController::class, 'atualizarSenha'])->name('conta.senha');

    Route::resource('categorias', CategoriaController::class)->except(['show']);
    Route::patch('categorias/{categoria}/alternar', [CategoriaController::class, 'alternar'])->name('categorias.alternar');

    Route::resource('banners', BannerController::class)->except(['show']);
    Route::patch('banners/{banner}/alternar', [BannerController::class, 'alternar'])->name('banners.alternar');

    Route::resource('noticias', NoticiaController::class)->except(['show']);
    Route::patch('noticias/{noticia}/alternar', [NoticiaController::class, 'alternar'])->name('noticias.alternar');
    Route::get('noticias-lixeira', [NoticiaController::class, 'lixeira'])->name('noticias.lixeira');
    Route::patch('noticias/{id}/restaurar', [NoticiaController::class, 'restaurar'])->name('noticias.restaurar');
    Route::delete('noticias/{id}/excluir-definitivamente', [NoticiaController::class, 'excluirDefinitivamente'])->name('noticias.excluir-definitivamente');

    Route::resource('projetos', ProjetoController::class)->except(['show']);
    Route::patch('projetos/{projeto}/alternar', [ProjetoController::class, 'alternar'])->name('projetos.alternar');
    Route::get('projetos-lixeira', [ProjetoController::class, 'lixeira'])->name('projetos.lixeira');
    Route::patch('projetos/{id}/restaurar', [ProjetoController::class, 'restaurar'])->name('projetos.restaurar');
    Route::delete('projetos/{id}/excluir-definitivamente', [ProjetoController::class, 'excluirDefinitivamente'])->name('projetos.excluir-definitivamente');

    Route::resource('eventos', EventoController::class)->except(['show']);
    Route::get('eventos-lixeira', [EventoController::class, 'lixeira'])->name('eventos.lixeira');
    Route::patch('eventos/{id}/restaurar', [EventoController::class, 'restaurar'])->name('eventos.restaurar');
    Route::delete('eventos/{id}/excluir-definitivamente', [EventoController::class, 'excluirDefinitivamente'])->name('eventos.excluir-definitivamente');

    Route::resource('galerias', GaleriaController::class)->except(['show']);
    Route::patch('galerias/{galeria}/alternar', [GaleriaController::class, 'alternar'])->name('galerias.alternar');

    Route::get('textos', [TextoInstitucionalController::class, 'index'])->name('textos.index');
    Route::get('textos/{texto}/editar', [TextoInstitucionalController::class, 'edit'])->name('textos.edit');
    Route::put('textos/{texto}', [TextoInstitucionalController::class, 'update'])->name('textos.update');

    Route::resource('equipe', MembroEquipeController::class)->except(['show'])->parameters(['equipe' => 'membro']);
    Route::patch('equipe/{membro}/alternar', [MembroEquipeController::class, 'alternar'])->name('equipe.alternar');

    Route::resource('depoimentos', DepoimentoController::class)->except(['show']);
    Route::patch('depoimentos/{depoimento}/alternar', [DepoimentoController::class, 'alternar'])->name('depoimentos.alternar');

    Route::resource('numeros-impacto', NumeroImpactoController::class)->except(['show']);
    Route::patch('numeros-impacto/{numeros_impacto}/alternar', [NumeroImpactoController::class, 'alternar'])->name('numeros-impacto.alternar');

    Route::get('contatos', [ContatoController::class, 'index'])->name('contatos.index');
    Route::get('contatos/exportar', [ContatoController::class, 'exportar'])->name('contatos.exportar');
    Route::get('contatos/{contato}', [ContatoController::class, 'show'])->name('contatos.show');
    Route::patch('contatos/{contato}/lido', [ContatoController::class, 'lido'])->name('contatos.lido');
    Route::patch('contatos/{contato}/respondido', [ContatoController::class, 'respondido'])->name('contatos.respondido');
    Route::patch('contatos/{contato}/notas', [ContatoController::class, 'notas'])->name('contatos.notas');
    Route::delete('contatos/{contato}', [ContatoController::class, 'destroy'])->name('contatos.destroy');

    Route::get('configuracoes', [ConfiguracaoController::class, 'index'])->name('configuracoes.index');
    Route::put('configuracoes', [ConfiguracaoController::class, 'update'])->name('configuracoes.update');

    Route::post('imagens/{tipo}/{id}', [ImagemController::class, 'store'])->name('imagens.store');
    Route::delete('imagens/{imagem}', [ImagemController::class, 'destroy'])->name('imagens.destroy');
    Route::post('imagens/reordenar', [ImagemController::class, 'reordenar'])->name('imagens.reordenar');
});
