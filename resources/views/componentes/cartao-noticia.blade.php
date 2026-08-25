@props(['noticia', 'prioritaria' => false])
<article class="group">
    <a href="{{ route('noticias.show', $noticia) }}" class="block">
        <div class="relative overflow-hidden rounded aspect-[3/2] mb-4">
            <x-imagem :caminho="$noticia->imagem_capa" :alt="$noticia->imagem_capa_alt" :largura="800" :altura="533" :prioritaria="$prioritaria" sizes="(min-width:1024px) 33vw, 100vw" classe="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
        </div>
        <div class="space-y-2">
            <div class="flex items-center gap-3 text-xs font-util">
                <span class="px-2.5 py-1 rounded-full bg-verde-campo/10 text-verde-fundo font-semibold">{{ $noticia->categoria->nome }}</span>
                <time datetime="{{ $noticia->publicado_em->toDateString() }}" class="text-fumaca tabular-nums">{{ $noticia->publicado_em->translatedFormat('d \d\e F \d\e Y') }}</time>
            </div>
            <h3 class="line-clamp-2 group-hover:text-verde-fundo transition-colors duration-150">{{ $noticia->titulo }}</h3>
            <p class="text-fumaca text-sm line-clamp-2">{{ $noticia->resumo }}</p>
        </div>
    </a>
</article>
