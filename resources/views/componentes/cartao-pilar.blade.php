@props(['pilar'])
<a href="{{ route('projetos.index', ['pilar' => $pilar['chave']]) }}" class="group relative block overflow-hidden rounded aspect-[4/5] md:h-[480px] md:aspect-auto">
    <picture>
        <source type="image/avif" srcset="/estaticos/img/pilares/{{ $pilar['chave'] }}.avif">
        <source type="image/webp" srcset="/estaticos/img/pilares/{{ $pilar['chave'] }}.webp">
        <img src="/estaticos/img/pilares/{{ $pilar['chave'] }}.jpg" alt="Atividade de {{ $pilar['rotulo'] }} do Instituto Construindo Campeões" width="1200" height="1500" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
    </picture>
    <div class="absolute inset-0" style="background: linear-gradient(to top, rgb(2 26 56 / .82) 0%, rgb(2 26 56 / .25) 55%, rgb(2 26 56 / .1) 100%)"></div>

    <div class="absolute inset-x-0 bottom-0 p-6 space-y-2">
        <x-icone :nome="$pilar['icone']" classe="w-7 h-7 text-ouro" />
        <x-grau :n="$pilar['grau']" :pilar="$pilar['rotulo']" />
        <h3 class="text-white">{{ $pilar['rotulo'] }}</h3>
        <p class="text-white/80 text-sm leading-relaxed max-h-0 opacity-0 group-hover:max-h-24 group-hover:opacity-100 transition-[opacity] duration-300 overflow-hidden">
            {{ \Illuminate\Support\Str::of($pilar['texto']?->corpo ?? '')->stripTags()->limit(110) }}
        </p>
    </div>
</a>
