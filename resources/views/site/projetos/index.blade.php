@extends('layouts.site')

@section('conteudo')
    <x-faixa-pagina eyebrow="Como atuamos" titulo="Projetos e Eventos" :migalhas="[
        ['nome' => 'Home', 'url' => route('home')],
        ['nome' => 'Projetos e Eventos'],
    ]" />

    <section class="sec py-16 md:py-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-abas-projetos-eventos ativa="projetos" />

            <form method="GET" action="{{ route('projetos.index') }}" class="flex flex-wrap items-center justify-between gap-4 mb-10">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('projetos.index', array_filter(['status' => $statusAtivo])) }}" @if(!$pilarAtivo) aria-current="page" @endif class="px-4 py-2 inline-flex items-center justify-center rounded-full text-sm font-util font-semibold border {{ !$pilarAtivo ? 'bg-verde-campo/10 text-verde-fundo border-verde-campo/30' : 'border-linha text-fumaca hover:border-verde-campo/40' }}">Todos</a>
                    @foreach(config('instituto.pilares') as $pilar)
                        <a href="{{ route('projetos.index', array_filter(['pilar' => $pilar, 'status' => $statusAtivo])) }}" @if($pilarAtivo === $pilar) aria-current="page" @endif class="px-4 py-2 inline-flex items-center justify-center rounded-full text-sm font-util font-semibold border {{ $pilarAtivo === $pilar ? 'bg-verde-campo/10 text-verde-fundo border-verde-campo/30' : 'border-linha text-fumaca hover:border-verde-campo/40' }}">{{ config("instituto.pilares_rotulo.{$pilar}") }}</a>
                    @endforeach
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('projetos.index', array_filter(['pilar' => $pilarAtivo, 'status' => 'ativo'])) }}" @if($statusAtivo === 'ativo') aria-current="page" @endif class="px-4 py-2 inline-flex items-center justify-center rounded-full text-sm font-util font-semibold border {{ $statusAtivo === 'ativo' ? 'bg-ouro/20 text-azul-faixa border-ouro/50' : 'border-linha text-fumaca' }}">Ativos</a>
                    <a href="{{ route('projetos.index', array_filter(['pilar' => $pilarAtivo, 'status' => 'concluido'])) }}" @if($statusAtivo === 'concluido') aria-current="page" @endif class="px-4 py-2 inline-flex items-center justify-center rounded-full text-sm font-util font-semibold border {{ $statusAtivo === 'concluido' ? 'bg-ouro/20 text-azul-faixa border-ouro/50' : 'border-linha text-fumaca' }}">Concluídos</a>
                </div>
            </form>

            <p class="text-sm text-fumaca font-util mb-6 tabular-nums">{{ $projetos->total() }} {{ Str::plural('projeto', $projetos->total()) }}</p>

            @if($projetos->isEmpty())
                <x-estado-vazio icone="diagram-project" titulo="Nenhum projeto neste filtro." acao-rotulo="Limpar filtros" :acao-url="route('projetos.index')" />
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($projetos as $indice => $projeto)
                        <x-cartao-projeto :projeto="$projeto" :prioritaria="$indice < 3" />
                    @endforeach
                </div>
                <x-paginacao :paginador="$projetos" />
            @endif
        </div>
    </section>
@endsection
