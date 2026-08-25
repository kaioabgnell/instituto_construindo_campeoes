<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Depoimento;
use App\Models\Galeria;
use App\Models\MembroEquipe;
use App\Models\TextoInstitucional;

class SobreController extends Controller
{
    public function index()
    {
        seo()->titulo('Sobre o Instituto')
            ->jsonLd(seo()->breadcrumbJsonLd([
                ['nome' => 'Home', 'url' => route('home')],
                ['nome' => 'Sobre Nós'],
            ]));

        return view('site.sobre', [
            'historia' => TextoInstitucional::porChave('sobre_historia'),
            'missao' => TextoInstitucional::porChave('missao'),
            'visao' => TextoInstitucional::porChave('visao'),
            'valores' => TextoInstitucional::porChave('valores'),
            'pilares' => collect(config('instituto.pilares'))->map(fn ($pilar) => [
                'chave' => $pilar,
                'rotulo' => config("instituto.pilares_rotulo.{$pilar}"),
                'icone' => config("instituto.pilares_icone.{$pilar}"),
                'grau' => config("instituto.pilares_grau.{$pilar}"),
                'texto' => TextoInstitucional::porChave("pilar_{$pilar}"),
            ]),
            'depoimentos' => Depoimento::ativo()->ordenado()->get(),
            'diretoria' => MembroEquipe::ativo()->tipo('diretoria')->ordenado()->get(),
            'equipe' => MembroEquipe::ativo()->tipo('equipe')->ordenado()->get(),
            'galerias' => Galeria::ativo()->contexto('sobre')->ordenado()->with('imagens')->get(),
        ]);
    }
}
