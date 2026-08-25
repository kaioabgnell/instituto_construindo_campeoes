@props(['eyebrow' => null, 'titulo', 'migalhas' => null, 'altura' => 'py-16 md:py-20'])
<div class="bg-azul-faixa pt-[68px] lg:pt-[88px] {{ $altura }}">
    <div class="max-w-wrap mx-auto px-5 md:px-8 space-y-4">
        @if($migalhas)
            <x-migalhas :itens="$migalhas" />
        @endif
        <div class="space-y-3">
            @if($eyebrow)
                <x-eyebrow sobre-fundo="true">{{ $eyebrow }}</x-eyebrow>
            @endif
            <h1 class="text-white">{{ $titulo }}</h1>
        </div>
    </div>
</div>
