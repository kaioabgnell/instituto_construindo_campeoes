@extends('layouts.site')

@section('conteudo')
    <x-hero-video :banner="$banners->first()" />

    {{-- Chamada de doação --}}
    <section class="bg-azul-faixa relative overflow-hidden">
        <div class="absolute top-0 inset-x-0 z-20 h-[3px] bg-gradient-to-r from-azul-clara via-azul-clara/60 to-ouro"></div>
        <x-letreiro texto="SUA DOAÇÃO TRANSFORMA VIDAS" :repeticoes="5" :duracao="70" />
        <div class="relative z-10 max-w-wrap mx-auto px-5 md:px-8 py-10 flex flex-col md:flex-row md:items-center gap-6 justify-between">
            <div class="space-y-2">
                <p class="eyebrow text-ouro">Apoie</p>
                <p class="text-white text-lg md:text-xl font-body max-w-xl">{{ \Illuminate\Support\Str::of($doeIntro?->corpo ?? '')->stripTags() }}</p>
                <div class="flex items-center gap-2 pt-1">
                    <span class="text-white/70 text-sm font-util">Chave PIX:</span>
                    <span class="text-white text-sm font-util font-semibold">{{ \App\Models\Configuracao::valor('pix_chave') }}</span>
                    <button type="button" data-copiar="{{ \App\Models\Configuracao::valor('pix_chave') }}" data-copiado-rotulo="Copiado" data-mensagem-copia="Chave PIX copiada." class="text-ouro text-sm font-util font-semibold underline underline-offset-2">copiar</button>
                </div>
            </div>
            <div class="flex gap-3 shrink-0">
                <x-botao :href="route('doe')" variante="primario" tamanho="lg" icone="hand-holding-heart">Doar agora</x-botao>
            </div>
        </div>
    </section>

    {{-- Resumo institucional --}}
    <section class="sec py-20 md:py-28" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-5">
                <p class="eyebrow">Quem somos</p>
                <h2>{{ $resumo?->titulo }}</h2>
                <div class="prosa text-fumaca">{!! $resumo?->corpo !!}</div>

                @if($expansaoInterior)
                    <div class="border-l-4 border-ouro bg-giz rounded-r p-5 md:p-6 space-y-2">
                        @if($expansaoInterior->subtitulo)
                            <p class="eyebrow text-verde-fundo text-xs">{{ $expansaoInterior->subtitulo }}</p>
                        @endif
                        <h3 class="text-lg">{{ $expansaoInterior->titulo }}</h3>
                        <div class="prosa text-fumaca text-sm leading-relaxed">{!! $expansaoInterior->corpo !!}</div>
                    </div>
                @endif

                <a href="{{ route('sobre') }}" class="inline-flex items-center gap-2 font-util font-semibold text-verde-fundo">
                    Conheça nossa história <x-icone nome="arrow-right" classe="w-4 h-4" />
                </a>
            </div>
            <div class="lg:col-span-5 relative">
                <div class="rounded overflow-hidden aspect-[4/5]">
                    <picture>
                        <source type="image/avif" srcset="/estaticos/img/pilares/educacao.avif">
                        <source type="image/webp" srcset="/estaticos/img/pilares/educacao.webp">
                        <img src="/estaticos/img/pilares/educacao.jpg" alt="Criança em atividade educativa do Instituto Construindo Campeões" width="1200" height="1500" loading="lazy" class="w-full h-full object-cover">
                    </picture>
                </div>
                <div class="absolute -bottom-3 left-8 right-8"><div class="faixa"></div></div>
            </div>
        </div>
    </section>

    {{-- Os 4 pilares --}}
    <section class="py-4 md:py-8" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8 grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($pilares as $pilar)
                <x-cartao-pilar :pilar="$pilar" />
            @endforeach
        </div>
    </section>

    {{-- Projetos em destaque --}}
    @if($projetosDestaque->isNotEmpty())
    <section class="sec py-20 md:py-28" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <div class="flex items-end justify-between mb-10 gap-4">
                <x-titulo-secao eyebrow="Em andamento" titulo="Projetos em destaque" />
                <a href="{{ route('projetos.index') }}" class="hidden md:inline-flex items-center gap-2 font-util font-semibold text-verde-fundo shrink-0">
                    Ver todos os projetos <x-icone nome="arrow-right" classe="w-4 h-4" />
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($projetosDestaque as $indice => $projeto)
                    <x-cartao-projeto :projeto="$projeto" :prioritaria="$indice === 0" />
                @endforeach
            </div>
            <div class="mt-8 md:hidden">
                <x-botao :href="route('projetos.index')" variante="secundario">Ver todos os projetos</x-botao>
            </div>
        </div>
    </section>
    @endif

    {{-- Números de impacto --}}
    @if($numeros->isNotEmpty())
    <section class="bg-azul-faixa py-16 md:py-20" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8 grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($numeros as $numero)
                <x-contador-impacto :numero="$numero" />
            @endforeach
        </div>
    </section>
    @endif

    {{-- Últimas notícias --}}
    @if($noticias->isNotEmpty())
    <section class="sec py-20 md:py-28" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <div class="flex items-end justify-between mb-10 gap-4">
                <x-titulo-secao eyebrow="Fique por dentro" titulo="Últimas notícias" />
                <a href="{{ route('noticias.index') }}" class="hidden md:inline-flex items-center gap-2 font-util font-semibold text-verde-fundo shrink-0">
                    Todas as notícias <x-icone nome="arrow-right" classe="w-4 h-4" />
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($noticias as $noticia)
                    <x-cartao-noticia :noticia="$noticia" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Depoimento em destaque --}}
    @if($depoimento)
    <section class="py-20 md:py-28 bg-giz" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8 max-w-3xl">
            <div class="relative text-center space-y-6">
                <x-icone nome="quote-left" classe="w-12 h-12 text-ouro/20 mx-auto" />
                <p class="font-body italic text-fumaca" style="font-size: clamp(1.375rem, 2.2vw, 1.875rem); line-height: 1.5">{{ $depoimento->texto }}</p>
                <div class="flex items-center justify-center gap-3">
                    @if($depoimento->foto)
                        <img src="/midia/{{ $depoimento->foto }}" alt="" width="64" height="64" class="w-16 h-16 rounded-full object-cover" loading="lazy">
                    @else
                        <div class="w-16 h-16 rounded-full bg-azul-faixa text-white flex items-center justify-center font-util font-semibold text-lg">{{ mb_substr($depoimento->nome, 0, 1) }}</div>
                    @endif
                    <div class="text-left">
                        <p class="font-util font-semibold text-grafite">{{ $depoimento->nome }}</p>
                        <p class="text-sm text-fumaca">{{ $depoimento->papel }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Pre-rodape de conversao --}}
    <section class="relative py-24 md:py-32 overflow-hidden" data-revelar>
        <picture>
            <source type="image/avif" srcset="/estaticos/img/pilares/transformacao.avif">
            <source type="image/webp" srcset="/estaticos/img/pilares/transformacao.webp">
            <img src="/estaticos/img/pilares/transformacao.jpg" alt="" width="1200" height="1500" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
        </picture>
        <div class="absolute inset-0 bg-azul-noite/75"></div>
        <div class="relative max-w-wrap mx-auto px-5 md:px-8 text-center space-y-6">
            <h2 class="text-white">Faça parte desta construção</h2>
            <div class="flex flex-wrap justify-center gap-4">
                <x-botao :href="route('doe')" variante="primario" tamanho="lg" icone="hand-holding-heart">Doar agora</x-botao>
                <x-botao :href="'https://wa.me/'.\App\Models\Configuracao::valor('whatsapp_numero')" variante="claro" tamanho="lg">Falar no WhatsApp</x-botao>
            </div>
        </div>
    </section>
@endsection
