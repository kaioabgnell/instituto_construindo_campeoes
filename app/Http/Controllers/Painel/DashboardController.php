<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Contato;
use App\Models\Evento;
use App\Models\MembroEquipe;
use App\Models\Noticia;
use App\Models\Projeto;

class DashboardController extends Controller
{
    public function index()
    {
        return view('painel.dashboard', [
            'noticiasPublicadas' => Noticia::publicado()->count(),
            'projetosAtivos' => Projeto::ativo()->count(),
            'proximosEventosCount' => Evento::publicado()->proximos()->count(),
            'mensagensNaoLidas' => Contato::naoLido()->count(),
            'bannersAtivos' => Banner::vigente()->count(),
            'membrosEquipe' => MembroEquipe::ativo()->count(),
            'ultimosContatos' => Contato::latest('created_at')->take(5)->get(),
            'proximosEventos' => Evento::publicado()->proximos()->take(5)->get(),
        ]);
    }
}
