<picture>
    <source type="image/avif" srcset="{{ $base() }}-400.avif 400w, {{ $base() }}-800.avif 800w, {{ $base() }}-1200.avif 1200w, {{ $base() }}-1600.avif 1600w" sizes="{{ $sizes }}">
    <source type="image/webp" srcset="{{ $base() }}-400.webp 400w, {{ $base() }}-800.webp 800w, {{ $base() }}-1200.webp 1200w, {{ $base() }}-1600.webp 1600w" sizes="{{ $sizes }}">
    <img
        src="{{ $base() }}-800.jpg"
        srcset="{{ $base() }}-400.jpg 400w, {{ $base() }}-800.jpg 800w, {{ $base() }}-1200.jpg 1200w, {{ $base() }}-1600.jpg 1600w"
        sizes="{{ $sizes }}"
        width="{{ $largura }}"
        height="{{ $altura }}"
        alt="{{ $alt }}"
        loading="{{ $prioritaria ? 'eager' : 'lazy' }}"
        @if($prioritaria) fetchpriority="high" @endif
        decoding="async"
        {{ $attributes->merge(['class' => $classe]) }}
    >
</picture>
