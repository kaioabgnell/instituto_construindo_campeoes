@extends('layouts.site')

@section('conteudo')
    <div class="relative pt-[68px] lg:pt-[88px]">
        <div class="relative aspect-[21/9] min-h-[280px] overflow-hidden">
            <x-imagem :caminho="$projeto->imagem_capa" :alt="$projeto->imagem_capa_alt" :largura="1920" :altura="823" prioritaria="true" sizes="100vw" classe="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0" style="background: linear-gradient(to top, rgb(2 26 56 / .85) 0%, rgb(2 26 56 / .2) 60%)"></div>
            <div class="absolute inset-x-0 bottom-0 max-w-wrap mx-auto px-5 md:px-8 pb-8 space-y-3">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur text-white text-xs font-util font-semibold"><x-grau :n="$projeto->pilarGrau()" /> {{ $projeto->pilarRotulo() }}</span>
                    <span class="px-3 py-1 rounded-full text-xs font-util font-semibold {{ $projeto->status === 'ativo' ? 'bg-ouro text-azul-faixa' : 'bg-white/15 text-white backdrop-blur' }}">{{ $projeto->status === 'ativo' ? 'Ativo' : 'Concluído' }}</span>
                </div>
                <h1 class="text-white">{{ $projeto->titulo }}</h1>
            </div>
        </div>
    </div>

    <div class="max-w-wrap mx-auto px-5 md:px-8 py-14 grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-8 space-y-10">
            <p class="text-lg text-fumaca">{{ $projeto->resumo }}</p>
            <div class="prosa">{!! $projeto->corpoHtml() !!}</div>

            @if($projeto->imagens->isNotEmpty())
                <div>
                    <h3 class="mb-4">Galeria</h3>
                    <x-grade-galeria :imagens="$projeto->imagens" />
                </div>
            @endif

            @if($projeto->eventos->isNotEmpty())
                <div>
                    <h3 class="mb-4">Eventos deste projeto</h3>
                    <div class="divide-y divide-linha border-t border-b border-linha">
                        @foreach($projeto->eventos as $evento)
                            <x-linha-evento :evento="$evento" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <aside class="lg:col-span-4">
            <div class="sticky top-28 bg-white border border-linha rounded p-6 space-y-4">
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-fumaca">Pilar</dt><dd class="font-util font-semibold text-right">{{ $projeto->pilarRotulo() }}</dd></div>
                    @if($projeto->local)<div class="flex justify-between gap-4"><dt class="text-fumaca">Local</dt><dd class="font-util font-semibold text-right">{{ $projeto->local }}</dd></div>@endif
                    @if($projeto->publico_alvo)<div class="flex justify-between gap-4"><dt class="text-fumaca">Público</dt><dd class="font-util font-semibold text-right">{{ $projeto->publico_alvo }}</dd></div>@endif
                    @if($projeto->beneficiados)<div class="flex justify-between gap-4"><dt class="text-fumaca">Beneficiados</dt><dd class="font-util font-semibold text-right tabular-nums">{{ number_format($projeto->beneficiados, 0, ',', '.') }}</dd></div>@endif
                    @if($projeto->periodo_inicio)
                        <div class="flex justify-between gap-4"><dt class="text-fumaca">Período</dt><dd class="font-util font-semibold text-right">{{ $projeto->periodo_inicio->format('Y') }} @if($projeto->periodo_fim) – {{ $projeto->periodo_fim->format('Y') }} @else – atual @endif</dd></div>
                    @endif
                    @if($projeto->parceirosLista())
                        <div><dt class="text-fumaca mb-1">Parceiros</dt><dd class="font-util text-sm">@foreach($projeto->parceirosLista() as $parceiro){{ $parceiro }}<br>@endforeach</dd></div>
                    @endif
                </dl>
                <x-botao :href="route('doe')" variante="primario" class="w-full" icone="hand-holding-heart">Apoiar este projeto</x-botao>
            </div>
        </aside>
    </div>

    @if($outros->isNotEmpty())
    <section class="sec py-20 md:py-28 bg-giz">
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-titulo-secao eyebrow="Mesmo pilar" titulo="Outros projetos" class="mb-10" />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($outros as $outro)
                    <x-cartao-projeto :projeto="$outro" />
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
