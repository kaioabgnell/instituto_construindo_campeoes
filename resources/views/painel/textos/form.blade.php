@extends('layouts.painel')
@section('titulo', 'Editar: ' . $texto->titulo)
@section('conteudo')
    <x-painel.cabecalho-pagina :titulo="'Editar: '.$texto->titulo" />
    @if($ondeAparece)
        <p class="text-sm text-fumaca -mt-4 flex items-center gap-2"><x-icone nome="circle-exclamation" classe="w-3.5 h-3.5" /> Aparece em: {{ $ondeAparece }}</p>
    @endif

    <form method="POST" action="{{ route('painel.textos.update', $texto) }}" enctype="multipart/form-data" class="bg-white border border-linha rounded p-6 max-w-3xl space-y-5">
        @csrf @method('PUT')
        <x-painel.campo nome="titulo" rotulo="Título" obrigatorio :valor="$texto->titulo" />
        <x-painel.campo nome="subtitulo" rotulo="Subtítulo" :valor="$texto->subtitulo" />
        <div>
            <label for="campo-corpo" class="block text-sm font-semibold text-grafite mb-1.5">Corpo (HTML simples)</label>
            <textarea id="campo-corpo" name="corpo" rows="10" class="w-full px-3.5 py-2.5 rounded border border-linha text-sm font-mono">{{ old('corpo', $texto->corpo) }}</textarea>
            <p class="text-xs text-fumaca mt-1">Tags permitidas: p, a, strong, em, ul, ol, li, h2, h3, h4, blockquote.</p>
        </div>
        @if(in_array($texto->chave, ['sobre_historia']))
            <x-painel.upload-imagem nome="imagem" alt-nome="imagem_alt" :atual="$texto->imagem" :alt-atual="$texto->imagem_alt" rotulo="Imagem (opcional)" />
        @endif
        <div class="flex gap-3 pt-2">
            <x-botao :href="route('painel.textos.index')" variante="secundario">Cancelar</x-botao>
            <x-botao tipo="submit" variante="primario">Salvar</x-botao>
        </div>
    </form>
@endsection
