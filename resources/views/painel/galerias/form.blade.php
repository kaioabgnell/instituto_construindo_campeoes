@extends('layouts.painel')
@section('titulo', $galeria->exists ? 'Editar Galeria' : 'Nova Galeria')
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="$galeria->exists ? 'Editar Galeria' : 'Nova Galeria'" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form method="POST" action="{{ $galeria->exists ? route('painel.galerias.update', $galeria) : route('painel.galerias.store') }}" class="lg:col-span-4 bg-white border border-linha rounded p-6 space-y-5 h-fit">
            @csrf
            @if($galeria->exists) @method('PUT') @endif
            <x-painel.campo nome="titulo" rotulo="Título" obrigatorio :valor="$galeria->titulo" />
            <x-painel.campo nome="descricao" rotulo="Descrição" tipo="textarea" :valor="$galeria->descricao" />
            <x-painel.campo nome="contexto" rotulo="Contexto" tipo="select" obrigatorio :valor="$galeria->contexto ?? 'sobre'" :opcoes="['sobre' => 'Página Sobre Nós', 'geral' => 'Geral']" />
            <x-painel.campo nome="ordem" rotulo="Ordem" tipo="number" :valor="$galeria->ordem ?? 0" />
            <x-painel.campo nome="ativo" tipo="checkbox" rotulo="Ativa" :valor="$galeria->exists ? $galeria->ativo : true" />
            <div class="flex gap-3">
                <x-botao :href="route('painel.galerias.index')" variante="secundario">Cancelar</x-botao>
                <x-botao tipo="submit" variante="primario">Salvar</x-botao>
            </div>
        </form>

        @if($galeria->exists)
            <div class="lg:col-span-8 bg-white border border-linha rounded p-6">
                <h2 class="text-base font-semibold mb-4">Fotos</h2>
                <x-painel.upload-galeria tipo="galerias" :id="$galeria->id" :imagens="$galeria->imagens" />
            </div>
        @endif
    </div>
@endsection
