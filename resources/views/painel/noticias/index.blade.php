@extends('layouts.painel')
@section('titulo', 'Notícias')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Notícias" novo-rotulo="Nova notícia" :novo-url="route('painel.noticias.create')" />
    <a href="{{ route('painel.noticias.lixeira') }}" class="text-sm text-fumaca hover:text-erro font-semibold -mt-4 inline-flex items-center gap-1"><x-icone nome="trash" classe="w-3.5 h-3.5" /> Lixeira</a>

    <form method="GET" class="flex flex-wrap gap-3">
        <input type="search" name="busca" value="{{ request('busca') }}" placeholder="Buscar…" autocomplete="off" spellcheck="false" class="px-3 py-2 rounded border border-linha text-sm flex-1 min-w-[200px]">
        <select name="categoria" onchange="this.form.submit()" class="px-3 py-2 rounded border border-linha text-sm bg-white">
            <option value="">Todas as categorias</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(request('categoria')==$categoria->id)>{{ $categoria->nome }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded border border-linha text-sm bg-white">
            <option value="">Todos os status</option>
            <option value="publicado" @selected(request('status')==='publicado')>Publicado</option>
            <option value="rascunho" @selected(request('status')==='rascunho')>Rascunho</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded border border-azul-faixa text-azul-faixa text-sm font-semibold">Filtrar</button>
    </form>

    @if($noticias->isEmpty())
        <x-estado-vazio icone="newspaper" titulo="Nenhuma notícia cadastrada." acao-rotulo="+ Nova notícia" :acao-url="route('painel.noticias.create')" />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Lista de notícias</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Capa</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Título</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Categoria</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Status</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Destaque</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Data</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($noticias as $noticia)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3"><img src="/midia/{{ $noticia->imagem_capa }}" alt="" class="w-12 h-12 rounded object-cover"></td>
                            <td class="px-4 py-3 font-semibold max-w-xs truncate" title="{{ $noticia->titulo }}">{{ $noticia->titulo }}</td>
                            <td class="px-4 py-3">{{ $noticia->categoria->nome }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $noticia->status === 'publicado' ? 'text-verde-fundo' : 'text-fumaca' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $noticia->status === 'publicado' ? 'bg-verde-campo' : 'bg-fumaca' }}"></span>
                                    {{ $noticia->status === 'publicado' ? 'Publicado' : 'Rascunho' }}
                                </span>
                            </td>
                            <td class="px-4 py-3"><x-painel.estado-toggle :ativo="$noticia->destaque" :url="route('painel.noticias.alternar', $noticia)" rotulo="Destacar na home" /></td>
                            <td class="px-4 py-3 text-right tabular-nums text-fumaca">{{ $noticia->publicado_em->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.noticias.edit', $noticia) }}" aria-label="Editar {{ $noticia->titulo }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.noticias.destroy', $noticia)" titulo="Excluir notícia?" :descricao="'A notícia \'' . $noticia->titulo . '\' será movida para a lixeira.'"  :alvo="'notícia ' . $noticia->titulo" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-paginacao :paginador="$noticias" />
    @endif
@endsection
