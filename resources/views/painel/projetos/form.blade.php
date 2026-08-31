@extends('layouts.painel')
@section('titulo', $projeto->exists ? 'Editar Projeto' : 'Novo Projeto')
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="$projeto->exists ? 'Editar Projeto' : 'Novo Projeto'" />

    <form method="POST" action="{{ $projeto->exists ? route('painel.projetos.update', $projeto) : route('painel.projetos.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if($projeto->exists) @method('PUT') @endif

        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white border border-linha rounded p-6 space-y-5">
                <x-painel.campo nome="titulo" rotulo="Título" obrigatorio :valor="$projeto->titulo" />
                <x-painel.campo nome="resumo" rotulo="Resumo" tipo="textarea" obrigatorio :valor="$projeto->resumo" />
                <div>
                    <label for="campo-corpo" class="block text-sm font-semibold text-grafite mb-1.5">Corpo<span class="text-erro" aria-hidden="true"> *</span></label>
                    <textarea id="campo-corpo" name="corpo" data-editor-markdown rows="14" class="w-full">{{ old('corpo', $projeto->corpo) }}</textarea>
                    @error('corpo')<p class="text-xs text-erro mt-1">{{ $message }}</p>@enderror
                </div>
                <x-painel.campo nome="parceiros" rotulo="Parceiros" tipo="textarea" :valor="$projeto->parceiros" ajuda="Um por linha." />
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <x-painel.campo nome="pilar" rotulo="Pilar" tipo="select" obrigatorio :valor="$projeto->pilar" :opcoes="collect(config('instituto.pilares'))->mapWithKeys(fn($p) => [$p => config('instituto.pilares_rotulo.' . $p)])" />
                <x-painel.campo nome="status" rotulo="Status" tipo="select" obrigatorio :valor="$projeto->status ?? 'ativo'" :opcoes="['ativo' => 'Ativo', 'concluido' => 'Concluído']" />
                <x-painel.campo nome="destaque" tipo="checkbox" rotulo="Destaque" ajuda="Aparece na home" :valor="$projeto->destaque" />
                <x-painel.campo nome="ordem" rotulo="Ordem" tipo="number" :valor="$projeto->ordem ?? 0" />
            </div>

            <div class="bg-white border border-linha rounded p-6">
                <x-painel.upload-imagem nome="imagem_capa" alt-nome="imagem_capa_alt" :atual="$projeto->imagem_capa" :alt-atual="$projeto->imagem_capa_alt" rotulo="Imagem de capa" :obrigatorio="!$projeto->exists" proporcao="21:9" />
            </div>

            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <x-painel.campo nome="local" rotulo="Local" :valor="$projeto->local" />
                <x-painel.campo nome="publico_alvo" rotulo="Público-alvo" :valor="$projeto->publico_alvo" />
                <x-painel.campo nome="beneficiados" rotulo="Beneficiados" tipo="number" :valor="$projeto->beneficiados" />
                <div class="grid grid-cols-2 gap-3">
                    <x-painel.campo nome="periodo_inicio" rotulo="Início" tipo="date" :valor="$projeto->periodo_inicio?->toDateString()" />
                    <x-painel.campo nome="periodo_fim" rotulo="Fim" tipo="date" :valor="$projeto->periodo_fim?->toDateString()" />
                </div>
            </div>

            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <p class="eyebrow text-fumaca text-[10px]">SEO</p>
                <x-painel.campo nome="meta_titulo" rotulo="Meta título" :valor="$projeto->meta_titulo" />
                <x-painel.campo nome="meta_descricao" rotulo="Meta descrição" tipo="textarea" :valor="$projeto->meta_descricao" />
            </div>

            <div class="flex gap-3">
                <x-botao :href="route('painel.projetos.index')" variante="secundario">Cancelar</x-botao>
                <x-botao tipo="submit" variante="primario">Salvar</x-botao>
            </div>
        </div>
    </form>

    {{-- A galeria tem formulários próprios (envio, exclusão e reordenação), então fica
         fora do form principal: <form> aninhado é HTML inválido — o navegador fecha o
         form externo no primeiro </form>, o que jogava a coluna lateral e o botão Salvar
         para fora dele. Mesmo arranjo de painel/galerias/form.blade.php. --}}
    @if($projeto->exists)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8 bg-white border border-linha rounded p-6">
                <h2 class="text-base font-semibold mb-4">Galeria</h2>
                <x-painel.upload-galeria tipo="projetos" :id="$projeto->id" :imagens="$projeto->imagens" />
            </div>
        </div>
    @endif
@endsection
