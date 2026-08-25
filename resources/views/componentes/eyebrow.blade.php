@props(['sobreFundo' => false])
<p {{ $attributes->merge(['class' => 'eyebrow ' . ($sobreFundo ? 'text-ouro' : 'text-verde-fundo')]) }}>
    {{ $slot }}
</p>
