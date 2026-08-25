@props(['projeto', 'prioritaria' => false])
<article class="group">
    <a href="{{ route('projetos.show', $projeto) }}" class="block">
        <div class="relative overflow-hidden rounded aspect-video mb-4">
            <x-imagem :caminho="$projeto->imagem_capa" :alt="$projeto->imagem_capa_alt" :largura="800" :altura="450" :prioritaria="$prioritaria" sizes="(min-width:1024px) 33vw, 100vw" classe="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]" />
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-util font-semibold {{ $projeto->status === 'ativo' ? 'bg-ouro text-azul-faixa' : 'bg-linha text-fumaca' }}">
                {{ $projeto->status === 'ativo' ? 'Ativo' : 'Concluído' }}
            </span>
        </div>
        <div class="space-y-2">
            <div class="flex items-center gap-2 text-xs font-util font-semibold text-verde-fundo uppercase tracking-wider">
                <x-grau :n="$projeto->pilarGrau()" />
                {{ $projeto->pilarRotulo() }}
            </div>
            <h3 class="line-clamp-2 group-hover:text-verde-fundo transition-colors duration-150">{{ $projeto->titulo }}</h3>
            <p class="text-fumaca text-sm line-clamp-2">{{ $projeto->resumo }}</p>
            @if($projeto->local || $projeto->beneficiados)
                <p class="text-xs text-fumaca font-util">
                    @if($projeto->local){{ $projeto->local }}@endif
                    @if($projeto->local && $projeto->beneficiados) &middot; @endif
                    @if($projeto->beneficiados){{ number_format($projeto->beneficiados, 0, ',', '.') }} beneficiados @endif
                </p>
            @endif
        </div>
    </a>
</article>
