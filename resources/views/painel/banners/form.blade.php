@extends('layouts.painel')
@section('titulo', $banner->exists ? 'Editar Banner' : 'Novo Banner')
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="$banner->exists ? 'Editar Banner' : 'Novo Banner'" />

    <form method="POST" action="{{ $banner->exists ? route('painel.banners.update', $banner) : route('painel.banners.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if($banner->exists) @method('PUT') @endif

        <div class="lg:col-span-8 bg-white border border-linha rounded p-6 space-y-5">
            <x-painel.campo nome="eyebrow" rotulo="Eyebrow" :valor="$banner->eyebrow" ajuda="Ex.: Instituto Construindo Campeões" />
            <x-painel.campo nome="titulo" rotulo="Título" obrigatorio :valor="$banner->titulo" />
            <x-painel.campo nome="subtitulo" rotulo="Subtítulo" tipo="textarea" :valor="$banner->subtitulo" />
            <div class="grid grid-cols-2 gap-4">
                <x-painel.campo nome="cta_rotulo" rotulo="CTA principal — rótulo" :valor="$banner->cta_rotulo" />
                <x-painel.campo nome="cta_url" rotulo="CTA principal — URL" :valor="$banner->cta_url" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-painel.campo nome="cta2_rotulo" rotulo="CTA secundário — rótulo" :valor="$banner->cta2_rotulo" />
                <x-painel.campo nome="cta2_url" rotulo="CTA secundário — URL" :valor="$banner->cta2_url" />
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <x-painel.campo nome="tipo" rotulo="Tipo" tipo="select" obrigatorio :valor="$banner->tipo ?? 'imagem'" :opcoes="['imagem' => 'Imagem', 'video' => 'Vídeo']" x-on:change="tipoVideo = $event.target.value === 'video'" x-data />
                <div x-data="{ tipoVideo: {{ ($banner->tipo ?? 'imagem') === 'video' ? 'true' : 'false' }} }">
                    <div x-show="!tipoVideo">
                        <x-painel.upload-imagem nome="imagem" alt-nome="imagem_alt" :atual="$banner->imagem" :alt-atual="$banner->imagem_alt" rotulo="Imagem do banner" proporcao="16:9" />
                    </div>
                    <div x-show="tipoVideo" class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1">Vídeo MP4</label>
                            <input type="file" name="video" accept="video/mp4" class="text-xs w-full">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Vídeo WebM</label>
                            <input type="file" name="video_webm" accept="video/webm" class="text-xs w-full">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Pôster (imagem estática)</label>
                            <input type="file" name="poster" accept="image/*" class="text-xs w-full">
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <x-painel.campo nome="ordem" rotulo="Ordem" tipo="number" :valor="$banner->ordem ?? 0" />
                <x-painel.campo nome="ativo" tipo="checkbox" rotulo="Ativo" :valor="$banner->exists ? $banner->ativo : true" />
                <div class="grid grid-cols-2 gap-3">
                    <x-painel.campo nome="publicado_de" rotulo="Publicado de" tipo="date" :valor="$banner->publicado_de?->toDateString()" />
                    <x-painel.campo nome="publicado_ate" rotulo="até" tipo="date" :valor="$banner->publicado_ate?->toDateString()" />
                </div>
            </div>

            <div class="flex gap-3">
                <x-botao :href="route('painel.banners.index')" variante="secundario">Cancelar</x-botao>
                <x-botao tipo="submit" variante="primario">Salvar</x-botao>
            </div>
        </div>
    </form>
@endsection
