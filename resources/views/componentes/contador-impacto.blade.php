@props(['numero'])
<div class="text-center space-y-3">
    <x-icone :nome="$numero->icone" classe="w-8 h-8 text-ouro mx-auto" />
    <p class="font-display font-extrabold text-white tabular-nums" style="font-stretch: 125%; font-size: clamp(2.5rem, 5vw, 4rem); line-height: 1">
        <span data-contador data-valor="{{ $numero->valor }}">0</span>{{ $numero->sufixo ? ' '.$numero->sufixo : '' }}
    </p>
    <p class="eyebrow text-white/70 justify-center">{{ $numero->rotulo }}</p>
</div>
