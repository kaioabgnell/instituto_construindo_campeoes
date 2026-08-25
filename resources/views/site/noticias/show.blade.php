@extends('layouts.site')

@section('conteudo')
    <article class="pt-[68px] lg:pt-[88px]">
        <div class="max-w-wrap mx-auto px-5 md:px-8 pt-10 space-y-4">
            <x-migalhas :itens="[
                ['nome' => 'Home', 'url' => route('home')],
                ['nome' => 'Notícias', 'url' => route('noticias.index')],
                ['nome' => $noticia->titulo],
            ]" class="text-fumaca [&_a]:text-fumaca [&_a:hover]:text-verde-fundo" />

            <div class="flex items-center gap-3 text-xs font-util">
                <span class="px-2.5 py-1 rounded-full bg-verde-campo/10 text-verde-fundo font-semibold">{{ $noticia->categoria->nome }}</span>
                <time datetime="{{ $noticia->publicado_em->toDateString() }}" class="text-fumaca tabular-nums">{{ $noticia->publicado_em->translatedFormat('d \d\e F \d\e Y') }}</time>
                <span class="text-fumaca">por {{ $noticia->autor }}</span>
            </div>
            <h1>{{ $noticia->titulo }}</h1>
            <p class="text-lg text-fumaca max-w-3xl">{{ $noticia->resumo }}</p>
        </div>

        <div class="max-w-wrap mx-auto px-5 md:px-8 mt-8">
            <div class="rounded overflow-hidden aspect-video">
                <x-imagem :caminho="$noticia->imagem_capa" :alt="$noticia->imagem_capa_alt" :largura="1600" :altura="900" prioritaria="true" sizes="1280px" classe="w-full h-full object-cover" />
            </div>
        </div>

        <div class="max-w-wrap mx-auto px-5 md:px-8 mt-14 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <aside class="hidden lg:flex lg:col-span-1 flex-col items-center sticky top-28 h-fit">
                <x-compartilhar :url="url()->current()" :titulo="$noticia->titulo" />
            </aside>

            <div class="lg:col-span-8 lg:col-start-3 space-y-10">
                <div class="prosa mx-auto">{!! $noticia->corpoHtml() !!}</div>

                <div class="flex justify-center"><x-no-faixa /></div>

                <div class="lg:hidden flex justify-center">
                    <x-compartilhar :url="url()->current()" :titulo="$noticia->titulo" />
                </div>

                @if($noticia->imagens->isNotEmpty())
                    <div>
                        <h3 class="mb-4">Galeria</h3>
                        <x-grade-galeria :imagens="$noticia->imagens" />
                    </div>
                @endif
            </div>
        </div>

        @if($relacionadas->isNotEmpty())
        <section class="sec py-20 md:py-28 mt-14 bg-giz">
            <div class="max-w-wrap mx-auto px-5 md:px-8">
                <x-titulo-secao eyebrow="Continue lendo" titulo="Leia também" class="mb-10" />
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relacionadas as $relacionada)
                        <x-cartao-noticia :noticia="$relacionada" />
                    @endforeach
                </div>
            </div>
        </section>
        @endif
    </article>
@endsection
