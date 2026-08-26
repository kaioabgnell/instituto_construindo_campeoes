<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Depoimento;
use App\Models\Noticia;
use App\Models\NumeroImpacto;
use App\Models\Projeto;
use App\Models\TextoInstitucional;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $dados = Cache::remember('home.dados', 600, function () {
            return [
                'banners' => Banner::vigente()->ordenado()->get(),
                'resumo' => TextoInstitucional::porChave('home_resumo'),
                'expansaoInterior' => TextoInstitucional::porChave('home_expansao_interior'),
                'pilares' => collect(config('instituto.pilares'))->map(fn ($pilar) => [
                    'chave' => $pilar,
                    'rotulo' => config("instituto.pilares_rotulo.{$pilar}"),
                    'icone' => config("instituto.pilares_icone.{$pilar}"),
                    'grau' => config("instituto.pilares_grau.{$pilar}"),
                    'texto' => TextoInstitucional::porChave("pilar_{$pilar}"),
                ]),
                'projetosDestaque' => static::projetosDestaque(),
                'numeros' => NumeroImpacto::ativo()->ordenado()->get(),
                'noticias' => Noticia::publicado()->with('categoria')->latest('publicado_em')->take(3)->get(),
                'depoimento' => Depoimento::ativo()->ordenado()->first(),
                'doeIntro' => TextoInstitucional::porChave('doe_intro'),
            ];
        });

        seo()->titulo('Instituto Construindo Campeões — '.config('instituto.slogan'), comSufixo: false)
            ->jsonLd(seo()->breadcrumbJsonLd([['nome' => 'Home', 'url' => route('home')]]));

        return view('site.home', $dados);
    }

    protected static function projetosDestaque()
    {
        $destaque = Projeto::destaque()->ordenado()->take(3)->get();

        return $destaque->isNotEmpty() ? $destaque : Projeto::ordenado()->take(3)->get();
    }
}
