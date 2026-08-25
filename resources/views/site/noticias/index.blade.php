@extends('layouts.site')

@section('conteudo')
    <x-faixa-pagina eyebrow="Fique por dentro" titulo="Notícias" :migalhas="[
        ['nome' => 'Home', 'url' => route('home')],
        ['nome' => 'Notícias'],
    ]" />

    <section class="sec py-16 md:py-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <form method="GET" action="{{ route('noticias.index') }}" class="flex flex-col md:flex-row gap-4 mb-10">
                <div class="relative flex-1">
                    <label for="busca-noticias" class="sr-only">Buscar notícias…</label>
                    <x-icone nome="magnifying-glass" classe="w-4 h-4 text-fumaca absolute left-4 top-1/2 -translate-y-1/2" />
                    <input type="search" id="busca-noticias" name="busca" value="{{ $busca }}" placeholder="Buscar notícias…" autocomplete="off" spellcheck="false" class="w-full pl-11 pr-4 py-3 rounded border border-linha focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro font-body">
                </div>
                <button type="submit" class="sr-only">Buscar</button>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('noticias.index') }}" @if(!$categoriaAtiva) aria-current="page" @endif class="px-4 py-2 inline-flex items-center justify-center rounded-full text-sm font-util font-semibold border {{ !$categoriaAtiva ? 'bg-verde-campo/10 text-verde-fundo border-verde-campo/30' : 'border-linha text-fumaca hover:border-verde-campo/40' }}">Todas</a>
                    @foreach($categorias as $categoria)
                        <a href="{{ route('noticias.index', array_filter(['categoria' => $categoria->slug, 'busca' => $busca])) }}" @if($categoriaAtiva === $categoria->slug) aria-current="page" @endif class="px-4 py-2 inline-flex items-center justify-center rounded-full text-sm font-util font-semibold border {{ $categoriaAtiva === $categoria->slug ? 'bg-verde-campo/10 text-verde-fundo border-verde-campo/30' : 'border-linha text-fumaca hover:border-verde-campo/40' }}">{{ $categoria->nome }}</a>
                    @endforeach
                </div>
            </form>

            @if($noticias->isEmpty())
                @if($busca || $categoriaAtiva)
                    <x-estado-vazio icone="magnifying-glass" titulo="Nenhuma notícia encontrada para “{{ $busca }}”." acao-rotulo="Limpar filtros" :acao-url="route('noticias.index')" />
                @else
                    <x-estado-vazio icone="newspaper" titulo="Ainda não há notícias publicadas. Volte em breve." />
                @endif
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($noticias as $indice => $noticia)
                        <x-cartao-noticia :noticia="$noticia" :prioritaria="$indice < 3" />
                    @endforeach
                </div>
                <x-paginacao :paginador="$noticias" />
            @endif
        </div>
    </section>
@endsection
