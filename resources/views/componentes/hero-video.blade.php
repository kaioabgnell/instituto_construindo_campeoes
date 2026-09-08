@props(['banner'])
<section class="relative min-h-[480px] md:min-h-[560px] max-h-[640px] md:max-h-[820px] h-[78svh] md:h-[88svh] overflow-hidden">
    <div class="absolute inset-0 bg-azul-noite">
        @if($banner && $banner->tipo === 'video' && $banner->video)
            <video
                id="video-hero"
                class="absolute inset-0 w-full h-full object-cover animate-[kenburns_20s_ease-in-out_infinite_alternate]"
                muted loop playsinline preload="none"
                poster="/{{ $banner->poster ?? 'estaticos/img/hero-poster.jpg' }}"
                aria-hidden="true"
                data-mp4="/{{ $banner->video }}"
                data-webm="{{ $banner->video_webm ? '/'.$banner->video_webm : '' }}"
            ></video>
        @elseif($banner && $banner->imagem)
            <img src="/midia/{{ $banner->imagem }}" alt="{{ $banner->imagem_alt }}" class="absolute inset-0 w-full h-full object-cover" fetchpriority="high" width="1920" height="1080">
        @else
            <img src="/estaticos/img/hero-poster.jpg" alt="" class="absolute inset-0 w-full h-full object-cover" fetchpriority="high" width="1280" height="720">
        @endif
        <div class="absolute inset-0" style="background: linear-gradient(105deg, rgb(2 26 56 / .90) 0%, rgb(2 26 56 / .72) 45%, rgb(2 26 56 / .35) 100%)"></div>
    </div>

    <div class="relative h-full flex flex-col justify-end pb-10 md:pb-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8 w-full">
            <div class="max-w-4xl space-y-4 md:space-y-6">
                @if($banner?->eyebrow)
                    <p class="eyebrow text-ouro">{{ $banner->eyebrow }}</p>
                @endif
                {{-- O h1 global (app.css) escala só em vw — em telas largas e baixas (ex.: monitor
                     1792×740) isso faz o título invadir a faixa do cabeçalho fixo, e no mobile o
                     piso do clamp (2.75rem) é grande demais para a largura estreita: palavras como
                     "OPORTUNIDADES" não cabem lado a lado com outras, o título quebra em 3-4 linhas
                     e também empurra o conteúdo para cima da logo. Redefinimos o tamanho por
                     breakpoint: menor e proporcional à largura no mobile, valor original a partir do
                     md, e uma variante extra baseada em vh só no desktop com pouca altura. --}}
                <h1 class="text-white text-[clamp(2.1rem,7.5vw,2.85rem)] md:text-[clamp(2.75rem,6.2vw,5.5rem)] md:[@media(max-height:760px)]:text-[clamp(2.25rem,6vh,3.75rem)]">{{ $banner->titulo ?? 'OPORTUNIDADES QUE TRANSFORMAM VIDAS' }}</h1>
                @if($banner?->subtitulo)
                    <p class="text-lead text-white/85 text-lg md:text-xl max-w-xl">{{ $banner->subtitulo }}</p>
                @endif
                <div class="flex flex-wrap gap-4 pt-2">
                    @if($banner?->cta_rotulo)
                        <x-botao :href="$banner->cta_url" variante="primario" tamanho="lg" icone="hand-holding-heart">{{ $banner->cta_rotulo }}</x-botao>
                    @endif
                    @if($banner?->cta2_rotulo)
                        <x-botao :href="$banner->cta2_url" variante="claro" tamanho="lg">{{ $banner->cta2_rotulo }}</x-botao>
                    @endif
                </div>
            </div>

            <div class="mt-6 md:mt-10 flex gap-6 overflow-x-auto pb-1" style="scroll-snap-type: x proximity">
                @foreach(config('instituto.pilares') as $pilar)
                    <a href="{{ route('projetos.index', ['pilar' => $pilar]) }}" class="shrink-0 flex items-center gap-2 text-white/90 hover:text-ouro transition-colors duration-150" style="scroll-snap-align: start">
                        <x-grau :n="config('instituto.pilares_grau.'.$pilar)" />
                        <span class="font-util text-xs font-semibold uppercase tracking-wider">{{ config('instituto.pilares_rotulo.'.$pilar) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @if($banner && $banner->tipo === 'video' && $banner->video)
        <button
            type="button"
            id="botao-pausar-video"
            aria-label="Pausar vídeo de fundo"
            aria-pressed="false"
            class="absolute bottom-6 right-6 z-10 w-10 h-10 rounded-full bg-white/15 backdrop-blur text-white flex items-center justify-center hover:bg-white/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro"
        >
            <x-icone nome="pause" classe="w-4 h-4" titulo="Pausar vídeo" />
        </button>
    @endif

    <div class="absolute bottom-0 inset-x-0"><div class="faixa"></div></div>
</section>
