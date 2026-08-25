@props(['imagens'])
@if($imagens->isNotEmpty())
<div class="grid grid-cols-2 md:grid-cols-3 gap-3">
    @foreach($imagens as $imagem)
        <a href="/midia/{{ $imagem->caminho }}" class="glightbox block relative overflow-hidden rounded aspect-square group" data-gallery="galeria" data-title="{{ $imagem->legenda }}">
            <img src="/midia/{{ $imagem->caminho }}" alt="{{ $imagem->alt }}" width="{{ $imagem->largura }}" height="{{ $imagem->altura }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
        </a>
    @endforeach
</div>
@else
    <x-estado-vazio icone="images" titulo="Esta galeria ainda não tem fotos." />
@endif
