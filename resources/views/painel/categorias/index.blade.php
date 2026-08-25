@extends('layouts.painel')
@section('titulo', 'Categorias')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Categorias" novo-rotulo="Nova categoria" :novo-url="route('painel.categorias.create')" />

    @if($categorias->isEmpty())
        <x-estado-vazio icone="filter" titulo="Nenhuma categoria cadastrada." acao-rotulo="+ Nova categoria" :acao-url="route('painel.categorias.create')" />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Lista de categorias de notícias</caption>
                <thead class="bg-giz">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Nome</th>
                        <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Slug</th>
                        <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Notícias</th>
                        <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ativo</th>
                        <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-linha">
                    @foreach($categorias as $categoria)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3 font-semibold">{{ $categoria->nome }}</td>
                            <td class="px-4 py-3 text-fumaca font-mono text-xs">{{ $categoria->slug }}</td>
                            <td class="px-4 py-3 tabular-nums">{{ $categoria->noticias_count }}</td>
                            <td class="px-4 py-3"><x-painel.estado-toggle :ativo="$categoria->ativo" :url="route('painel.categorias.alternar', $categoria)" rotulo="Ativar/desativar categoria" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.categorias.edit', $categoria) }}" aria-label="Editar {{ $categoria->nome }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.categorias.destroy', $categoria)" :titulo="'Excluir categoria?'" :descricao="'A categoria \'' . $categoria->nome . '\' será removida.'"  :alvo="'categoria ' . $categoria->nome" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-paginacao :paginador="$categorias" />
    @endif
@endsection
