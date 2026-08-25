@props(['eyebrow' => null, 'titulo', 'faixa' => false, 'sobreFundo' => false])
<div {{ $attributes->merge(['class' => 'stack space-y-3']) }}>
    @if($eyebrow)
        <x-eyebrow :sobre-fundo="$sobreFundo">{{ $eyebrow }}</x-eyebrow>
    @endif
    <h2 class="{{ $sobreFundo ? 'text-white' : '' }}">{{ $titulo }}</h2>
    @if($faixa)
        <div class="faixa faixa--fina faixa--ouro w-16"></div>
    @endif
</div>
