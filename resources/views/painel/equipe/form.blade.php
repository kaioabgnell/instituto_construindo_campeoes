@extends('layouts.painel')
@section('titulo', $membro->exists ? 'Editar Membro' : 'Novo Membro')
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="$membro->exists ? 'Editar Membro' : 'Novo Membro'" />

    <form method="POST" action="{{ $membro->exists ? route('painel.equipe.update', $membro) : route('painel.equipe.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if($membro->exists) @method('PUT') @endif
        <div class="lg:col-span-8 bg-white border border-linha rounded p-6 space-y-5">
            <x-painel.campo nome="nome" rotulo="Nome" obrigatorio :valor="$membro->nome" />
            <x-painel.campo nome="cargo" rotulo="Cargo" obrigatorio :valor="$membro->cargo" />
            <x-painel.campo nome="tipo" rotulo="Tipo" tipo="select" obrigatorio :valor="$membro->tipo ?? 'equipe'" :opcoes="['diretoria' => 'Diretoria', 'equipe' => 'Equipe', 'conselho' => 'Conselho']" />
            <x-painel.campo nome="bio" rotulo="Biografia" tipo="textarea" :valor="$membro->bio" />
            <div class="grid grid-cols-2 gap-4">
                <x-painel.campo nome="instagram" rotulo="Instagram (URL)" :valor="$membro->instagram" />
                <x-painel.campo nome="linkedin" rotulo="LinkedIn (URL)" :valor="$membro->linkedin" />
            </div>
        </div>
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-linha rounded p-6">
                <x-painel.upload-imagem nome="foto" alt-nome="foto_alt" :atual="$membro->foto" :alt-atual="$membro->foto_alt" rotulo="Foto" proporcao="1:1" />
            </div>
            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <x-painel.campo nome="ordem" rotulo="Ordem" tipo="number" :valor="$membro->ordem ?? 0" />
                <x-painel.campo nome="ativo" tipo="checkbox" rotulo="Ativo" :valor="$membro->exists ? $membro->ativo : true" />
            </div>
            <div class="flex gap-3">
                <x-botao :href="route('painel.equipe.index')" variante="secundario">Cancelar</x-botao>
                <x-botao tipo="submit" variante="primario">Salvar</x-botao>
            </div>
        </div>
    </form>
@endsection
