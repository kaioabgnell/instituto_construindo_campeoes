@props(['ativo', 'url', 'rotulo'])
<button
    type="button"
    data-alternar-url="{{ $url }}"
    aria-pressed="{{ $ativo ? 'true' : 'false' }}"
    aria-label="{{ $rotulo }}"
    class="relative w-10 h-6 rounded-full transition-colors duration-150 {{ $ativo ? 'bg-verde-campo' : 'bg-linha' }}"
>
    <span class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform duration-150 {{ $ativo ? 'translate-x-4' : 'translate-x-0' }}"></span>
</button>
