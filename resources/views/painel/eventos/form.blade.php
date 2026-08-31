@extends('layouts.painel')
@section('titulo', $evento->exists ? 'Editar Evento' : 'Novo Evento')
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="$evento->exists ? 'Editar Evento' : 'Novo Evento'" />

    <form method="POST" action="{{ $evento->exists ? route('painel.eventos.update', $evento) : route('painel.eventos.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        @csrf
        @if($evento->exists) @method('PUT') @endif

        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white border border-linha rounded p-6 space-y-5">
                <x-painel.campo nome="titulo" rotulo="Título" obrigatorio :valor="$evento->titulo" />
                <x-painel.campo nome="resumo" rotulo="Resumo" tipo="textarea" obrigatorio :valor="$evento->resumo" />
                <div>
                    <label for="campo-corpo" class="block text-sm font-semibold text-grafite mb-1.5">Corpo</label>
                    <textarea id="campo-corpo" name="corpo" data-editor-markdown rows="10" class="w-full">{{ old('corpo', $evento->corpo) }}</textarea>
                </div>
            </div>

            <div class="bg-white border border-linha rounded p-6 space-y-5">
                <h2 class="text-base font-semibold">Local</h2>
                <x-painel.campo nome="local_nome" rotulo="Nome do local" obrigatorio :valor="$evento->local_nome" />
                <x-painel.campo nome="local_endereco" rotulo="Endereço" :valor="$evento->local_endereco" />
                <div class="grid grid-cols-2 gap-4">
                    <x-painel.campo nome="cidade" rotulo="Cidade" obrigatorio :valor="$evento->cidade ?? 'Goiânia'" />
                    <x-painel.campo nome="uf" rotulo="UF" obrigatorio :valor="$evento->uf ?? 'GO'" />
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <x-painel.campo nome="tipo_evento_id" rotulo="Tipo" tipo="select" :valor="$evento->tipo_evento_id" :opcoes="['' => 'Nenhum'] + $tipos->pluck('nome', 'id')->toArray()" />
                <x-painel.campo nome="projeto_id" rotulo="Projeto vinculado" tipo="select" :valor="$evento->projeto_id" :opcoes="['' => 'Nenhum'] + $projetos->pluck('titulo', 'id')->toArray()" />
                <div class="grid grid-cols-1 gap-4">
                    <x-painel.campo nome="data_inicio" rotulo="Data/hora de início" tipo="datetime-local" obrigatorio :valor="($evento->data_inicio ?? now())->format('Y-m-d\TH:i')" />
                    <x-painel.campo nome="data_fim" rotulo="Data/hora de fim" tipo="datetime-local" :valor="$evento->data_fim?->format('Y-m-d\TH:i')" />
                </div>
                <x-painel.campo nome="dia_inteiro" tipo="checkbox" rotulo="Dia inteiro" :valor="$evento->dia_inteiro" />
                <x-painel.campo nome="inscricao_url" rotulo="URL de inscrição" :valor="$evento->inscricao_url" />
                <x-painel.campo nome="gratuito" tipo="checkbox" rotulo="Gratuito" :valor="$evento->exists ? $evento->gratuito : true" />
                <x-painel.campo nome="destaque" tipo="checkbox" rotulo="Destaque" :valor="$evento->destaque" />
                <x-painel.campo nome="publicado" tipo="checkbox" rotulo="Publicado" :valor="$evento->exists ? $evento->publicado : true" />
            </div>

            <div class="bg-white border border-linha rounded p-6">
                <x-painel.upload-imagem nome="imagem_capa" alt-nome="imagem_capa_alt" :atual="$evento->imagem_capa" :alt-atual="$evento->imagem_capa_alt" rotulo="Imagem de capa" proporcao="21:9" />
            </div>

            <div class="flex gap-3">
                <x-botao :href="route('painel.eventos.index')" variante="secundario">Cancelar</x-botao>
                <x-botao tipo="submit" variante="primario">Salvar</x-botao>
            </div>
        </div>
    </form>

    {{-- A galeria tem formulários próprios (envio, exclusão e reordenação), então fica
         fora do form principal: <form> aninhado é HTML inválido — o navegador fecha o
         form externo no primeiro </form>, o que jogava a coluna lateral e o botão Salvar
         para fora dele. Mesmo arranjo de painel/galerias/form.blade.php. --}}
    @if($evento->exists)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-8 bg-white border border-linha rounded p-6">
                <h2 class="text-base font-semibold mb-4">Galeria</h2>
                <x-painel.upload-galeria tipo="eventos" :id="$evento->id" :imagens="$evento->imagens" />
            </div>
        </div>
    @endif
@endsection
