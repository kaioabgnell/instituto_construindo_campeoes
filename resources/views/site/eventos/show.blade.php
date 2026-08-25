@extends('layouts.site')

@section('conteudo')
    <div class="pt-[68px] lg:pt-[88px]">
        @if($evento->status() === 'realizado')
            <div class="bg-linha text-fumaca text-sm font-util text-center py-2.5">
                Este evento já foi realizado. <a href="{{ route('eventos.index') }}" class="underline underline-offset-2 font-semibold">Veja os próximos →</a>
            </div>
        @endif

        @if($evento->imagem_capa)
        <div class="relative aspect-[21/9] min-h-[240px] overflow-hidden">
            <x-imagem :caminho="$evento->imagem_capa" :alt="$evento->imagem_capa_alt" :largura="1920" :altura="823" prioritaria="true" sizes="100vw" classe="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0" style="background: linear-gradient(to top, rgb(2 26 56 / .85) 0%, rgb(2 26 56 / .2) 60%)"></div>
        </div>
        @else
        <div class="bg-azul-faixa"><div class="max-w-wrap mx-auto px-5 md:px-8 py-14"></div></div>
        @endif
    </div>

    <div class="max-w-wrap mx-auto px-5 md:px-8 py-14 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-8 space-y-6">
            <x-migalhas :itens="[
                ['nome' => 'Home', 'url' => route('home')],
                ['nome' => 'Projetos e Eventos', 'url' => route('projetos.index')],
                ['nome' => 'Eventos', 'url' => route('eventos.index')],
                ['nome' => $evento->titulo],
            ]" class="text-fumaca [&_a:hover]:text-verde-fundo" />
            <h1>{{ $evento->titulo }}</h1>
            <p class="text-lg text-fumaca">{{ $evento->resumo }}</p>
            @if($evento->corpo)
                <div class="prosa">{!! $evento->corpoHtml() !!}</div>
            @endif

            @if($evento->imagens->isNotEmpty())
                <x-grade-galeria :imagens="$evento->imagens" />
            @endif
        </div>

        <aside class="lg:col-span-4">
            <div class="sticky top-28 bg-white border border-linha rounded p-6 space-y-4">
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-fumaca">Data</dt><dd class="font-util font-semibold text-right"><time datetime="{{ $evento->data_inicio->toIso8601String() }}">{{ $evento->periodoFormatado() }}</time></dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-fumaca">Local</dt><dd class="font-util font-semibold text-right">{{ $evento->local_nome }}<br>{{ $evento->cidade }}/{{ $evento->uf }}</dd></div>
                    @if($evento->tipoEvento)<div class="flex justify-between gap-4"><dt class="text-fumaca">Tipo</dt><dd class="font-util font-semibold text-right">{{ $evento->tipoEvento->nome }}</dd></div>@endif
                    <div class="flex justify-between gap-4"><dt class="text-fumaca">Gratuito</dt><dd class="font-util font-semibold text-right">{{ $evento->gratuito ? 'Sim' : 'Não' }}</dd></div>
                    @if($evento->projeto)<div class="flex justify-between gap-4"><dt class="text-fumaca">Projeto</dt><dd class="font-util font-semibold text-right"><a href="{{ route('projetos.show', $evento->projeto) }}" class="text-verde-fundo underline underline-offset-2">{{ $evento->projeto->titulo }}</a></dd></div>@endif
                </dl>
                @if($evento->inscricao_url && $evento->status() === 'proximo')
                    <x-botao :href="$evento->inscricao_url" variante="primario" class="w-full">Inscreva-se</x-botao>
                @endif
                @if($evento->local_endereco)
                    <p class="text-xs text-fumaca flex items-start gap-1.5"><x-icone nome="location-dot" classe="w-3.5 h-3.5 shrink-0 mt-0.5" /> {{ $evento->local_endereco }}</p>
                @endif
            </div>
        </aside>
    </div>
@endsection
