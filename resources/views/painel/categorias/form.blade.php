@extends('layouts.painel')
@section('titulo', $categoria->exists ? 'Editar Categoria' : 'Nova Categoria')
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="$categoria->exists ? 'Editar Categoria' : 'Nova Categoria'" />

    <form method="POST" action="{{ $categoria->exists ? route('painel.categorias.update', $categoria) : route('painel.categorias.store') }}" class="bg-white border border-linha rounded p-6 max-w-xl space-y-5">
        @csrf
        @if($categoria->exists) @method('PUT') @endif
        <x-painel.campo nome="nome" rotulo="Nome" obrigatorio :valor="$categoria->nome" />
        <x-painel.campo nome="descricao" rotulo="Descrição" tipo="textarea" :valor="$categoria->descricao" />
        <x-painel.campo nome="ordem" rotulo="Ordem" tipo="number" :valor="$categoria->ordem ?? 0" />
        <x-painel.campo nome="ativo" tipo="checkbox" rotulo="Ativa" ajuda="Categoria visível no site" :valor="$categoria->exists ? $categoria->ativo : true" />
        <div class="flex gap-3 pt-2">
            <x-botao :href="route('painel.categorias.index')" variante="secundario">Cancelar</x-botao>
            <x-botao tipo="submit" variante="primario">Salvar</x-botao>
        </div>
    </form>
@endsection
