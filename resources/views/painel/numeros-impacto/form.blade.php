@extends('layouts.painel')
@section('titulo', $numero->exists ? 'Editar Número' : 'Novo Número')
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="$numero->exists ? 'Editar Número' : 'Novo Número'" />

    <form method="POST" action="{{ $numero->exists ? route('painel.numeros-impacto.update', $numero) : route('painel.numeros-impacto.store') }}" class="bg-white border border-linha rounded p-6 max-w-xl space-y-5">
        @csrf
        @if($numero->exists) @method('PUT') @endif
        <div class="grid grid-cols-3 gap-4">
            <x-painel.campo nome="prefixo" rotulo="Prefixo" :valor="$numero->prefixo" ajuda="Ex.: +" />
            <x-painel.campo nome="valor" rotulo="Valor" tipo="number" obrigatorio :valor="$numero->valor" />
            <x-painel.campo nome="sufixo" rotulo="Sufixo" :valor="$numero->sufixo" ajuda="Ex.: anos" />
        </div>
        <x-painel.campo nome="rotulo" rotulo="Rótulo" obrigatorio :valor="$numero->rotulo" />
        <x-painel.campo nome="icone" rotulo="Ícone" tipo="select" obrigatorio :valor="$numero->icone ?? 'users'" :opcoes="array_combine($icones, $icones)" />
        <x-painel.campo nome="ordem" rotulo="Ordem" tipo="number" :valor="$numero->ordem ?? 0" />
        <x-painel.campo nome="ativo" tipo="checkbox" rotulo="Ativo" :valor="$numero->exists ? $numero->ativo : true" />
        <div class="flex gap-3 pt-2">
            <x-botao :href="route('painel.numeros-impacto.index')" variante="secundario">Cancelar</x-botao>
            <x-botao tipo="submit" variante="primario">Salvar</x-botao>
        </div>
    </form>
@endsection
