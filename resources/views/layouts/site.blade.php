<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#042D5F">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if($ga4 = \App\Models\Configuracao::valor('seo_ga4_id'))
        <meta name="ga4-id" content="{{ $ga4 }}">
    @endif

    <title>{{ seo()->getTitulo() }}</title>
    <meta name="description" content="{{ seo()->getDescricao() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">

    <meta property="og:type" content="{{ seo()->getTipo() }}">
    <meta property="og:site_name" content="Instituto Construindo Campeões">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:title" content="{{ seo()->getTitulo() }}">
    <meta property="og:description" content="{{ seo()->getDescricao() }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ seo()->getImagemOg() }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">

    <link rel="preload" href="/estaticos/fontes/archivo-variable.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/estaticos/fontes/source-serif-4-variable.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/icons/sprite.svg" as="image" type="image/svg+xml">

    @foreach(seo()->todosOsJsonLd() as $bloco)
        <script type="application/ld+json">{!! json_encode($bloco, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach

    @stack('seo')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div id="anuncio-copia" class="sr-only" aria-live="polite"></div>

    <x-cabecalho />

    <main id="conteudo">
        @yield('conteudo')
    </main>

    <x-rodape />
    <x-botao-whatsapp />
    <x-aviso-cookies />
</body>
</html>
