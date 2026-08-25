@props(['paginador'])
@if($paginador->hasPages())
<nav aria-label="Paginação" class="flex items-center justify-center gap-2 pt-10">
    @if($paginador->onFirstPage())
        <span class="w-10 h-10 flex items-center justify-center rounded border border-linha text-linha" aria-hidden="true">
            <x-icone nome="chevron-right" classe="w-4 h-4 rotate-180" />
        </span>
    @else
        <a href="{{ $paginador->previousPageUrl() }}" rel="prev" aria-label="Página anterior" class="w-10 h-10 flex items-center justify-center rounded border border-linha text-azul-faixa hover:bg-giz">
            <x-icone nome="chevron-right" classe="w-4 h-4 rotate-180" />
        </a>
    @endif

    @foreach($paginador->getUrlRange(max(1, $paginador->currentPage() - 2), min($paginador->lastPage(), $paginador->currentPage() + 2)) as $pagina => $url)
        @if($pagina == $paginador->currentPage())
            <span aria-current="page" class="w-10 h-10 flex items-center justify-center rounded bg-azul-faixa text-white font-util text-sm tabular-nums">{{ $pagina }}</span>
        @else
            <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded border border-linha text-azul-faixa hover:bg-giz font-util text-sm tabular-nums">{{ $pagina }}</a>
        @endif
    @endforeach

    @if($paginador->hasMorePages())
        <a href="{{ $paginador->nextPageUrl() }}" rel="next" aria-label="Próxima página" class="w-10 h-10 flex items-center justify-center rounded border border-linha text-azul-faixa hover:bg-giz">
            <x-icone nome="chevron-right" classe="w-4 h-4" />
        </a>
    @else
        <span class="w-10 h-10 flex items-center justify-center rounded border border-linha text-linha" aria-hidden="true">
            <x-icone nome="chevron-right" classe="w-4 h-4" />
        </span>
    @endif
</nav>
@endif
