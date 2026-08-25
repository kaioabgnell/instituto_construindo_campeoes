<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Projeto;
use Illuminate\Http\Request;

class ProjetoController extends Controller
{
    public function index(Request $request)
    {
        $query = Projeto::query();

        if ($pilar = $request->string('pilar')->value()) {
            $query->where('pilar', $pilar);
        }

        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        $projetos = $query->ordenado()->paginate(config('instituto.paginacao.projetos'))->withQueryString();

        $temFiltro = $pilar || $status;
        seo()->titulo('Projetos')->jsonLd(seo()->breadcrumbJsonLd([
            ['nome' => 'Home', 'url' => route('home')],
            ['nome' => 'Projetos e Eventos'],
        ]));

        if ($temFiltro) {
            seo()->descricao('Filtro de projetos do Instituto Construindo Campeões.');
        }

        return view('site.projetos.index', [
            'projetos' => $projetos,
            'pilarAtivo' => $pilar,
            'statusAtivo' => $status,
        ]);
    }

    public function show(Projeto $projeto)
    {
        $outros = Projeto::where('pilar', $projeto->pilar)
            ->where('id', '!=', $projeto->id)
            ->ordenado()
            ->take(3)
            ->get();

        seo()->titulo($projeto->meta_titulo ?: $projeto->titulo)
            ->descricao($projeto->meta_descricao ?: $projeto->resumo)
            ->imagem($projeto->imagem_capa ? asset('midia/'.$projeto->imagem_capa) : null)
            ->jsonLd(seo()->breadcrumbJsonLd([
                ['nome' => 'Home', 'url' => route('home')],
                ['nome' => 'Projetos e Eventos', 'url' => route('projetos.index')],
                ['nome' => $projeto->titulo],
            ]));

        return view('site.projetos.show', [
            'projeto' => $projeto->load(['imagens', 'eventos' => fn ($q) => $q->publicado()->orderBy('data_inicio')]),
            'outros' => $outros,
        ]);
    }
}
