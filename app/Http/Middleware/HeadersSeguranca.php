<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HeadersSeguranca
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=(), payment=()');
        $response->headers->set('Content-Security-Policy', $this->csp());

        if (app()->environment('production')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    /**
     * Alpine.js (build padrão) avalia expressões inline via Function(), o que exige
     * 'unsafe-eval'; por isso não há nonce por requisição aqui — trade-off registrado
     * na spec 07 §4. A migração para @alpinejs/csp elimina essa necessidade no futuro.
     */
    protected function csp(): string
    {
        $diretivas = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-eval' https://www.googletagmanager.com",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: https://www.google-analytics.com https://*.googleapis.com https://*.gstatic.com",
            "font-src 'self'",
            "media-src 'self'",
            "frame-src https://www.google.com https://maps.google.com",
            "connect-src 'self' https://www.google-analytics.com",
            "form-action 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
        ];

        return implode('; ', $diretivas);
    }
}
