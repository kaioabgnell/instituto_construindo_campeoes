<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Noticia;
use Illuminate\Http\Request;

class NoticiaController extends Controller
{
    public function index(Request $request)
    {
        $query = Noticia::publicado()->with('categoria');

        if ($busca = $request->string('busca')->trim()->value()) {
            $query->where(fn ($q) => $q->where('titulo', 'like', "%{$busca}%")
                ->orWhere('resumo', 'like', "%{$busca}%")
                ->orWhere('corpo', 'like', "%{$busca}%"));
        }

        if ($categoriaSlug = $request->string('categoria')->value()) {
            $query->whereHas('categoria', fn ($q) => $q->where('slug', $categoriaSlug));
        }

        $noticias = $query->orderByDesc('publicado_em')
            ->paginate(config('instituto.paginacao.noticias'))
            ->withQueryString();

        $temFiltro = $busca || $categoriaSlug;

        if ($temFiltro) {
            seo()->titulo('Notícias', comSufixo: true);
        } else {
            seo()->titulo('Notícias');
        }

        seo()->jsonLd(seo()->breadcrumbJsonLd([
            ['nome' => 'Home', 'url' => route('home')],
            ['nome' => 'Notícias'],
        ]));

        return view('site.noticias.index', [
            'noticias' => $noticias,
            'categorias' => Categoria::ativo()->ordenado()->withCount('noticias')->get(),
            'busca' => $busca,
            'categoriaAtiva' => $categoriaSlug,
        ]);
    }

    public function show(Noticia $noticia)
    {
        if ($noticia->status !== 'publicado' || $noticia->publicado_em->isFuture()) {
            $assinado = request()->hasValidSignature();

            abort_unless($assinado, 404);
        }

        if (! request()->hasValidSignature() && ! str_contains(request()->userAgent() ?? '', 'bot')) {
            $noticia->increment('visualizacoes');
        }

        $relacionadas = Noticia::publicado()
            ->where('categoria_id', $noticia->categoria_id)
            ->where('id', '!=', $noticia->id)
            ->latest('publicado_em')
            ->take(3)
            ->get();

        seo()->titulo($noticia->metaTitulo(), comSufixo: true)
            ->descricao($noticia->metaDescricao())
            ->imagem($noticia->imagem_capa ? asset('midia/'.$noticia->imagem_capa) : null)
            ->tipo('article')
            ->jsonLd([
                '@context' => 'https://schema.org',
                '@type' => 'NewsArticle',
                'headline' => \Illuminate\Support\Str::limit($noticia->titulo, 110),
                'datePublished' => $noticia->publicado_em->toIso8601String(),
                'dateModified' => $noticia->updated_at->toIso8601String(),
                'author' => ['@type' => 'Organization', 'name' => 'Instituto Construindo Campeões'],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'Instituto Construindo Campeões',
                    'logo' => ['@type' => 'ImageObject', 'url' => asset('estaticos/img/logo-quadrada.webp')],
                ],
                'image' => [asset('midia/'.$noticia->imagem_capa)],
                'mainEntityOfPage' => url()->current(),
            ])
            ->jsonLd(seo()->breadcrumbJsonLd([
                ['nome' => 'Home', 'url' => route('home')],
                ['nome' => 'Notícias', 'url' => route('noticias.index')],
                ['nome' => $noticia->titulo],
            ]));

        return view('site.noticias.show', [
            'noticia' => $noticia->load('imagens'),
            'relacionadas' => $relacionadas,
        ]);
    }
}
