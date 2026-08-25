@php
    $numero = \App\Models\Configuracao::valor('whatsapp_numero');
    $mensagem = \App\Models\Configuracao::valor('whatsapp_mensagem', '');
@endphp
@if($numero)
<div
    x-data="{ expandido: false }"
    x-init="window.addEventListener('scroll', () => { expandido = window.scrollY > 400 }, { passive: true })"
    class="fixed z-40 transition-[bottom] duration-200"
    :style="$store.ui.cookiesVisivel
        ? 'right: 1.5rem; bottom: calc(6.5rem + env(safe-area-inset-bottom));'
        : 'right: 1.5rem; bottom: calc(1.5rem + env(safe-area-inset-bottom));'"
>
    <a
        href="https://wa.me/{{ $numero }}?text={{ urlencode($mensagem) }}"
        target="_blank"
        rel="noopener"
        aria-label="Conversar com o Instituto no WhatsApp"
        class="flex items-center gap-2 rounded-full bg-[#25D366] text-white shadow-[0_6px_20px_-4px_rgb(4_45_95_/_.35)] pl-3.5 pr-3.5 h-14 md:h-[60px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro"
        :class="expandido ? 'md:pr-5' : ''"
    >
        <x-icone nome="whatsapp" classe="w-7 h-7 shrink-0" titulo="WhatsApp" />
        <span
            x-show="expandido"
            x-transition:enter="transition ease-faixa duration-200"
            x-transition:enter-start="opacity-0 -translate-x-2"
            x-transition:enter-end="opacity-100 translate-x-0"
            class="hidden md:inline font-util font-semibold text-sm whitespace-nowrap"
            style="display: none;"
        >Fale com o Instituto</span>
    </a>
</div>
@endif
