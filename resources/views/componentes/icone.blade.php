<svg class="{{ $classe }}" {{ $titulo ? '' : 'aria-hidden="true"' }} focusable="false">
    @if($titulo)
        <title>{{ $titulo }}</title>
    @endif
    <use href="/icons/sprite.svg#{{ $nome }}"></use>
</svg>
