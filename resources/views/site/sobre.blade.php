@extends('layouts.site')

@section('conteudo')
    <x-faixa-pagina eyebrow="Quem somos" titulo="Sobre o Instituto" :migalhas="[
        ['nome' => 'Home', 'url' => route('home')],
        ['nome' => 'Sobre Nós'],
    ]" />

    {{-- Historia --}}
    <section class="sec py-20 md:py-28" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5">
                <div class="rounded overflow-hidden aspect-[4/5]">
                    <picture>
                        <source type="image/avif" srcset="/estaticos/img/pilares/cidadania.avif">
                        <source type="image/webp" srcset="/estaticos/img/pilares/cidadania.webp">
                        <img src="/estaticos/img/pilares/cidadania.jpg" alt="Crianças em atividade de cidadania do Instituto Construindo Campeões" width="1200" height="1500" loading="lazy" class="w-full h-full object-cover">
                    </picture>
                </div>
            </div>
            <div class="lg:col-span-7 space-y-5">
                <p class="eyebrow">Nossa trajetória</p>
                <h2>{{ $historia?->titulo }}</h2>
                <div class="prosa text-fumaca">{!! $historia?->corpo !!}</div>
                <x-no-faixa />
            </div>
        </div>
    </section>

    {{-- Missao Visao Valores --}}
    <section class="sec py-20 md:py-28 bg-giz" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white border border-linha rounded p-8 space-y-3">
                <x-icone nome="trophy" classe="w-7 h-7 text-ouro" />
                <h3>{{ $missao?->titulo }}</h3>
                <div class="text-fumaca text-sm leading-relaxed">{!! $missao?->corpo !!}</div>
            </div>
            <div class="bg-white border border-linha rounded p-8 space-y-3">
                <x-icone nome="eye" classe="w-7 h-7 text-ouro" />
                <h3>{{ $visao?->titulo }}</h3>
                <div class="text-fumaca text-sm leading-relaxed">{!! $visao?->corpo !!}</div>
            </div>
            <div class="bg-white border border-linha rounded p-8 space-y-3">
                <x-icone nome="shield-halved" classe="w-7 h-7 text-ouro" />
                <h3>{{ $valores?->titulo }}</h3>
                <div class="text-fumaca text-sm leading-relaxed prosa">{!! $valores?->corpo !!}</div>
            </div>
        </div>
    </section>

    {{-- Pilares horizontal --}}
    <section class="sec py-20 md:py-28" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-titulo-secao eyebrow="Como atuamos" titulo="Os 4 pilares" class="mb-10" />
            <div class="divide-y divide-linha border-t border-b border-linha">
                @foreach($pilares as $pilar)
                    <div class="py-6 flex flex-col md:flex-row md:items-center gap-4">
                        <div class="flex items-center gap-3 md:w-56 shrink-0">
                            <x-icone :nome="$pilar['icone']" classe="w-6 h-6 text-verde-fundo" />
                            <x-grau :n="$pilar['grau']" />
                            <h3 class="text-lg">{{ $pilar['rotulo'] }}</h3>
                        </div>
                        <p class="text-fumaca text-sm">{{ \Illuminate\Support\Str::of($pilar['texto']?->corpo ?? '')->stripTags() }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Depoimentos --}}
    @if($depoimentos->isNotEmpty())
    <section class="sec py-20 md:py-28 bg-giz" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-titulo-secao eyebrow="Quem viveu" titulo="Depoimentos" class="mb-10" />
            <x-carrossel-depoimentos :depoimentos="$depoimentos" />
        </div>
    </section>
    @endif

    {{-- Diretoria --}}
    @if($diretoria->isNotEmpty())
    <section class="sec py-20 md:py-28" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-titulo-secao eyebrow="Quem faz acontecer" titulo="Diretoria" class="mb-10" />
            <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                @foreach($diretoria as $membro)
                    <x-cartao-membro :membro="$membro" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Equipe --}}
    @if($equipe->isNotEmpty())
    <section class="sec py-8 md:py-12 pb-20 md:pb-28" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-titulo-secao eyebrow="No dia a dia" titulo="Equipe" class="mb-10" />
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                @foreach($equipe as $membro)
                    <x-cartao-membro :membro="$membro" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Galeria --}}
    @foreach($galerias as $galeria)
    <section class="sec py-20 md:py-28 bg-giz" data-revelar>
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-titulo-secao eyebrow="Registros" :titulo="$galeria->titulo" class="mb-10" />
            <x-grade-galeria :imagens="$galeria->imagens" />
        </div>
    </section>
    @endforeach
@endsection
