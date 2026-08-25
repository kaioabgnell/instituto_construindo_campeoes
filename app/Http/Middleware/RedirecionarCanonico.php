<?php

namespace App\Http\Middleware;

use App\Models\Redirecionamento;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirecionarCanonico
{
    public function handle(Request $request, Closure $next): Response
    {
        $ehAsset = $request->is('painel*', 'build/*', 'estaticos/*', 'icons/*', 'midia/*', '*.css', '*.js', '*.map', 'favicon*', 'robots.txt', 'sitemap.xml', 'site.webmanifest', 'apple-touch-icon.png', 'icon-*.png');

        if ($request->isMethod('GET') && ! $ehAsset) {
            if (app()->environment('production')) {
                if (! $request->secure()) {
                    return redirect()->secure($request->getRequestUri(), 301);
                }

                if (str_starts_with($request->getHost(), 'www.')) {
                    return redirect()->to(
                        'https://'.substr($request->getHost(), 4).$request->getRequestUri(),
                        301
                    );
                }
            }

            $caminho = $request->path();

            // barra final (exceto raiz)
            if ($caminho !== '/' && str_ends_with($caminho, '/')) {
                return redirect(rtrim('/'.$caminho, '/').($request->getQueryString() ? '?'.$request->getQueryString() : ''), 301);
            }

            // maiúsculas na URL
            $minusculo = strtolower($caminho);
            if ($caminho !== $minusculo && $caminho !== '/') {
                return redirect('/'.$minusculo.($request->getQueryString() ? '?'.$request->getQueryString() : ''), 301);
            }

            // slugs antigos cadastrados na tabela de redirecionamentos
            $redirecionamento = Redirecionamento::where('de', '/'.$caminho)->first();
            if ($redirecionamento) {
                $redirecionamento->increment('hits');

                return redirect($redirecionamento->para, $redirecionamento->codigo);
            }
        }

        return $next($request);
    }
}
