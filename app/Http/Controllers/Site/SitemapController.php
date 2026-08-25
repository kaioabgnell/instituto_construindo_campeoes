<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use App\Models\Noticia;
use App\Models\Projeto;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $xml = Cache::remember('sitemap.xml', 21600, function () {
            $urls = collect([
                ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
                ['loc' => route('doe'), 'priority' => '0.9', 'changefreq' => 'monthly'],
                ['loc' => route('sobre'), 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['loc' => route('noticias.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('projetos.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('eventos.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('contato.index'), 'priority' => '0.6', 'changefreq' => 'yearly'],
                ['loc' => route('privacidade'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ]);

            Noticia::publicado()->get()->each(fn ($n) => $urls->push([
                'loc' => route('noticias.show', $n), 'priority' => '0.7',
                'changefreq' => 'monthly', 'lastmod' => $n->updated_at->toAtomString(),
            ]));

            Projeto::query()->get()->each(fn ($p) => $urls->push([
                'loc' => route('projetos.show', $p), 'priority' => '0.7',
                'changefreq' => 'monthly', 'lastmod' => $p->updated_at->toAtomString(),
            ]));

            Evento::publicado()->get()->each(fn ($e) => $urls->push([
                'loc' => route('eventos.show', $e),
                'priority' => $e->status() === 'proximo' ? '0.7' : '0.4',
                'changefreq' => $e->status() === 'proximo' ? 'weekly' : 'yearly',
                'lastmod' => $e->updated_at->toAtomString(),
            ]));

            $itens = $urls->map(function ($u) {
                $lastmod = isset($u['lastmod']) ? "<lastmod>{$u['lastmod']}</lastmod>" : '';

                return "<url><loc>{$u['loc']}</loc>{$lastmod}<changefreq>{$u['changefreq']}</changefreq><priority>{$u['priority']}</priority></url>";
            })->implode('');

            return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$itens.'</urlset>';
        });

        return Response::make($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        if (! app()->environment('production')) {
            $conteudo = "User-agent: *\nDisallow: /\n";
        } else {
            $conteudo = implode("\n", [
                'User-agent: *',
                'Allow: /',
                'Disallow: /painel',
                'Disallow: /painel/',
                'Disallow: /*?busca=',
                'Disallow: /*?page=',
                '',
                'Sitemap: '.route('sitemap'),
            ]);
        }

        return Response::make($conteudo, 200, ['Content-Type' => 'text/plain']);
    }
}
