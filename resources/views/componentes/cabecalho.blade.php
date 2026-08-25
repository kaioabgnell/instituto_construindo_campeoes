@php
    $rotaAtual = request()->route()?->getName();
    $emProjetosEventos = str_starts_with($rotaAtual ?? '', 'projetos.') || str_starts_with($rotaAtual ?? '', 'eventos.');
@endphp
<header
    x-data="{ rolado: false }"
    x-init="rolado = window.scrollY > 80"
    @scroll.window.passive="rolado = window.scrollY > 80"
    :class="rolado || '{{ $rotaAtual }}' !== 'home' ? 'bg-azul-faixa/95 backdrop-blur shadow-sm' : 'bg-transparent'"
    class="fixed inset-x-0 top-0 z-50 transition-colors duration-200"
>
    <a href="#conteudo" class="sr-only-focusable fixed top-2 left-2 z-[60] bg-ouro text-azul-faixa px-4 py-2 rounded font-util font-semibold">Ir para o conteúdo</a>

    <div class="max-w-wrap mx-auto px-5 md:px-8 flex items-center justify-between h-[68px] md:h-[88px]">
        <a href="{{ route('home') }}" aria-label="Instituto Construindo Campeões — página inicial" class="shrink-0">
            <img src="/estaticos/img/logo-horizontal.webp" alt="" width="168" height="41" class="logo-branca h-8 md:h-10 w-auto" fetchpriority="high">
        </a>

        <nav aria-label="Principal" class="hidden lg:flex items-center gap-8 font-util text-sm font-semibold text-white">
            <a href="{{ route('home') }}" @if($rotaAtual==='home') aria-current="page" @endif class="hover:text-ouro transition-colors duration-150 {{ $rotaAtual==='home' ? 'text-ouro' : 'text-white' }}">Home</a>
            <a href="{{ route('sobre') }}" @if($rotaAtual==='sobre') aria-current="page" @endif class="hover:text-ouro transition-colors duration-150 {{ $rotaAtual==='sobre' ? 'text-ouro' : 'text-white' }}">Sobre Nós</a>
            <a href="{{ route('projetos.index') }}" @if($emProjetosEventos) aria-current="page" @endif class="hover:text-ouro transition-colors duration-150 {{ $emProjetosEventos ? 'text-ouro' : 'text-white' }}">Projetos e Eventos</a>
            <a href="{{ route('noticias.index') }}" @if(str_starts_with($rotaAtual ?? '', 'noticias.')) aria-current="page" @endif class="hover:text-ouro transition-colors duration-150 {{ str_starts_with($rotaAtual ?? '', 'noticias.') ? 'text-ouro' : 'text-white' }}">Notícias</a>
            <a href="{{ route('contato.index') }}" @if($rotaAtual==='contato.index') aria-current="page" @endif class="hover:text-ouro transition-colors duration-150 {{ $rotaAtual==='contato.index' ? 'text-ouro' : 'text-white' }}">Contato</a>
        </nav>

        <div class="flex items-center gap-3">
            <x-botao :href="route('doe')" variante="primario" tamanho="sm" icone="hand-holding-heart" class="hidden sm:inline-flex">
                Doar agora
            </x-botao>

            <div x-data="{ aberto: false }" class="lg:hidden">
                <button
                    type="button"
                    @click="aberto = true"
                    aria-label="Abrir menu"
                    :aria-expanded="aberto.toString()"
                    class="w-11 h-11 flex items-center justify-center text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro rounded"
                >
                    <x-icone nome="bars" classe="w-6 h-6" />
                </button>

                <div
                    x-show="aberto"
                    x-cloak
                    @keydown.escape.window="aberto = false"
                    class="fixed inset-0 z-[70]"
                    style="display: none;"
                >
                    <div class="absolute inset-0 bg-azul-noite/60" @click="aberto = false" x-show="aberto" x-transition.opacity></div>
                    <div
                        x-show="aberto"
                        x-transition:enter="transition ease-faixa duration-300"
                        x-transition:enter-start="translate-x-full"
                        x-transition:enter-end="translate-x-0"
                        x-transition:leave="transition ease-faixa duration-200"
                        x-transition:leave-start="translate-x-0"
                        x-transition:leave-end="translate-x-full"
                        class="absolute right-0 top-0 bottom-0 w-80 max-w-[85vw] bg-azul-faixa flex flex-col overscroll-contain"
                        style="padding-bottom: env(safe-area-inset-bottom);"
                        @click.outside="aberto = false"
                        x-trap.noscroll="aberto"
                    >
                        <div class="flex items-center justify-between px-5 h-[68px]">
                            <span class="sr-only">Menu</span>
                            <button type="button" @click="aberto = false" aria-label="Fechar menu" class="ml-auto w-11 h-11 flex items-center justify-center text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro rounded">
                                <x-icone nome="xmark" classe="w-6 h-6" />
                            </button>
                        </div>
                        <nav aria-label="Menu mobile" class="flex flex-col gap-1 px-5 py-4 font-util font-semibold text-xl text-white">
                            <a href="{{ route('home') }}" class="py-3 border-b border-white/10 text-white">Home</a>
                            <a href="{{ route('sobre') }}" class="py-3 border-b border-white/10 text-white">Sobre Nós</a>
                            <a href="{{ route('projetos.index') }}" class="py-3 border-b border-white/10 text-white">Projetos e Eventos</a>
                            <a href="{{ route('noticias.index') }}" class="py-3 border-b border-white/10 text-white">Notícias</a>
                            <a href="{{ route('contato.index') }}" class="py-3 border-b border-white/10 text-white">Contato</a>
                        </nav>
                        <div class="mt-auto px-5 py-6">
                            <x-botao :href="route('doe')" variante="primario" icone="hand-holding-heart" class="w-full">Doar agora</x-botao>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
