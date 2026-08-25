@props(['membro'])
<div class="text-center space-y-3">
    <div class="relative aspect-square rounded overflow-hidden bg-azul-faixa mx-auto max-w-[220px]">
        @if($membro->foto)
            <img src="/midia/{{ $membro->foto }}" alt="{{ $membro->foto_alt ?? $membro->nome }}" width="220" height="220" loading="lazy" class="w-full h-full object-cover grayscale hover:grayscale-0 transition-[filter] duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center text-white font-display font-extrabold text-3xl" style="font-stretch: 125%">{{ $membro->iniciais() }}</div>
        @endif
    </div>
    <div>
        <h3 class="text-lg">{{ $membro->nome }}</h3>
        <p class="eyebrow text-verde-fundo justify-center">{{ $membro->cargo }}</p>
    </div>
    @if($membro->instagram || $membro->linkedin)
        <div class="flex items-center justify-center gap-3">
            @if($membro->instagram)<a href="{{ $membro->instagram }}" target="_blank" rel="noopener" aria-label="Instagram de {{ $membro->nome }}" class="text-fumaca hover:text-verde-fundo"><x-icone nome="instagram" classe="w-4 h-4" /></a>@endif
            @if($membro->linkedin)<a href="{{ $membro->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn de {{ $membro->nome }}" class="text-fumaca hover:text-verde-fundo"><x-icone nome="linkedin-in" classe="w-4 h-4" /></a>@endif
        </div>
    @endif
</div>
