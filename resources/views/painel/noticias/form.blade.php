@extends('layouts.painel')
@section('titulo', $noticia->exists ? 'Editar Notícia' : 'Nova Notícia')
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="$noticia->exists ? 'Editar Notícia' : 'Nova Notícia'" />

    <form method="POST" action="{{ $noticia->exists ? route('painel.noticias.update', $noticia) : route('painel.noticias.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if($noticia->exists) @method('PUT') @endif

        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white border border-linha rounded p-6 space-y-5">
                <x-painel.campo nome="titulo" rotulo="Título" obrigatorio :valor="$noticia->titulo" />
                <x-painel.campo nome="resumo" rotulo="Resumo" tipo="textarea" obrigatorio :valor="$noticia->resumo" ajuda="Máximo 320 caracteres. Usado no card e na meta description." />
                <div>
                    <label for="campo-corpo" class="block text-sm font-semibold text-grafite mb-1.5">Corpo<span class="text-erro" aria-hidden="true"> *</span></label>
                    <textarea id="campo-corpo" name="corpo" data-editor-markdown rows="14" class="w-full">{{ old('corpo', $noticia->corpo) }}</textarea>
                    @error('corpo')<p class="text-xs text-erro mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <x-painel.campo nome="status" rotulo="Status" tipo="select" obrigatorio :valor="$noticia->status ?? 'rascunho'" :opcoes="['rascunho' => 'Rascunho', 'publicado' => 'Publicado']" />
                <x-painel.campo nome="publicado_em" rotulo="Data de publicação" tipo="datetime-local" obrigatorio :valor="($noticia->publicado_em ?? now())->format('Y-m-d\TH:i')" />
                <x-painel.campo nome="destaque" tipo="checkbox" rotulo="Destaque" ajuda="Aparece na home" :valor="$noticia->destaque" />
                <x-painel.campo nome="categoria_id" rotulo="Categoria" tipo="select" obrigatorio :valor="$noticia->categoria_id" :opcoes="$categorias->pluck('nome', 'id')" />
                <x-painel.campo nome="autor" rotulo="Autor" :valor="$noticia->autor ?? 'Instituto Construindo Campeões'" />
            </div>

            <div class="bg-white border border-linha rounded p-6">
                <x-painel.upload-imagem nome="imagem_capa" alt-nome="imagem_capa_alt" :atual="$noticia->imagem_capa" :alt-atual="$noticia->imagem_capa_alt" rotulo="Imagem de capa" :obrigatorio="!$noticia->exists" proporcao="16:9" />
            </div>

            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <p class="eyebrow text-fumaca text-[10px]">SEO</p>
                <x-painel.campo nome="meta_titulo" rotulo="Meta título" :valor="$noticia->meta_titulo" ajuda="Máx. 70 caracteres. Padrão: o título." />
                <x-painel.campo nome="meta_descricao" rotulo="Meta descrição" tipo="textarea" :valor="$noticia->meta_descricao" ajuda="Máx. 160 caracteres. Padrão: o resumo." />
            </div>

            <div class="flex gap-3">
                <x-botao :href="route('painel.noticias.index')" variante="secundario">Cancelar</x-botao>
                <x-botao tipo="submit" variante="primario">Salvar</x-botao>
            </div>
        </div>
    </form>

    {{-- A galeria tem formulários próprios (envio, exclusão e reordenação), então fica
         fora do form principal: <form> aninhado é HTML inválido — o navegador fecha o
         form externo no primeiro </form>, o que jogava a coluna lateral e o botão Salvar
         para fora dele. Mesmo arranjo de painel/galerias/form.blade.php. --}}
    @if($noticia->exists)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8 bg-white border border-linha rounded p-6">
                <h2 class="text-base font-semibold mb-4">Galeria</h2>
                <x-painel.upload-galeria tipo="noticias" :id="$noticia->id" :imagens="$noticia->imagens" />
            </div>
        </div>
    @endif
@endsection
