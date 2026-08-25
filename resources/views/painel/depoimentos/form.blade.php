@extends('layouts.painel')
@section('titulo', $depoimento->exists ? 'Editar Depoimento' : 'Novo Depoimento')
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="$depoimento->exists ? 'Editar Depoimento' : 'Novo Depoimento'" />

    <form method="POST" action="{{ $depoimento->exists ? route('painel.depoimentos.update', $depoimento) : route('painel.depoimentos.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if($depoimento->exists) @method('PUT') @endif
        <div class="lg:col-span-8 bg-white border border-linha rounded p-6 space-y-5">
            <div class="grid grid-cols-2 gap-4">
                <x-painel.campo nome="nome" rotulo="Nome" obrigatorio :valor="$depoimento->nome" />
                <x-painel.campo nome="papel" rotulo="Papel" obrigatorio :valor="$depoimento->papel" ajuda="Ex.: Mãe de atleta" />
            </div>
            <x-painel.campo nome="cidade" rotulo="Cidade" :valor="$depoimento->cidade" />
            <x-painel.campo nome="texto" rotulo="Texto" tipo="textarea" obrigatorio :valor="$depoimento->texto" ajuda="Máximo 600 caracteres." />
        </div>
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-linha rounded p-6">
                <x-painel.upload-imagem nome="foto" alt-nome="foto_alt" :atual="$depoimento->foto" :alt-atual="$depoimento->foto_alt" rotulo="Foto (opcional)" proporcao="1:1" />
            </div>
            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <x-painel.campo nome="ordem" rotulo="Ordem" tipo="number" :valor="$depoimento->ordem ?? 0" />
                <x-painel.campo nome="ativo" tipo="checkbox" rotulo="Ativo" :valor="$depoimento->exists ? $depoimento->ativo : true" />
            </div>
            <div class="flex gap-3">
                <x-botao :href="route('painel.depoimentos.index')" variante="secundario">Cancelar</x-botao>
                <x-botao tipo="submit" variante="primario">Salvar</x-botao>
            </div>
        </div>
    </form>
@endsection
