@props(['icone', 'valor', 'rotulo', 'url' => null])
@php $tag = $url ? 'a' : 'div'; @endphp
<{{ $tag }} @if($url) href="{{ $url }}" @endif class="bg-white border border-linha rounded p-5 flex items-center gap-4 {{ $url ? 'hover:border-verde-campo/40 transition-colors duration-150' : '' }}">
    <div class="w-11 h-11 rounded bg-verde-campo/10 text-verde-fundo flex items-center justify-center shrink-0">
        <x-icone :nome="$icone" classe="w-5 h-5" />
    </div>
    <div>
        <p class="text-2xl font-display font-extrabold tabular-nums" style="font-stretch: 118%">{{ $valor }}</p>
        <p class="text-xs text-fumaca">{{ $rotulo }}</p>
    </div>
</{{ $tag }}>
