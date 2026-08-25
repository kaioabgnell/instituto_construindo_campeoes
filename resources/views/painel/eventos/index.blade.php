@extends('layouts.painel')
@section('titulo', 'Eventos')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Eventos" novo-rotulo="Novo evento" :novo-url="route('painel.eventos.create')" />
    <a href="{{ route('painel.eventos.lixeira') }}" class="text-sm text-fumaca hover:text-erro font-semibold -mt-4 inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" aria-hidden="true"><use href="/icons/sprite.svg#trash"></use></svg> Lixeira</a>


    <form method="GET" class="flex flex-wrap gap-3">
        <input type="search" name="busca" value="{{ request('busca') }}" placeholder="Buscar…" autocomplete="off" class="px-3 py-2 rounded border border-linha text-sm flex-1 min-w-[200px]">
        <select name="quando" onchange="this.form.submit()" class="px-3 py-2 rounded border border-linha text-sm bg-white">
            <option value="">Todos</option>
            <option value="proximos" @selected(request('quando')==='proximos')>Próximos</option>
            <option value="realizados" @selected(request('quando')==='realizados')>Realizados</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded border border-azul-faixa text-azul-faixa text-sm font-semibold">Filtrar</button>
    </form>

    @if($eventos->isEmpty())
        <x-estado-vazio icone="calendar-days" titulo="Nenhum evento cadastrado." acao-rotulo="+ Novo evento" :acao-url="route('painel.eventos.create')" />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Lista de eventos</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Título</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Data</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Local</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Situação</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Publicado</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($eventos as $evento)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3 font-semibold max-w-xs truncate" title="{{ $evento->titulo }}">{{ $evento->titulo }}</td>
                            <td class="px-4 py-3 tabular-nums text-fumaca">{{ $evento->data_inicio->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-fumaca">{{ $evento->local_nome }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $evento->status() === 'proximo' ? 'bg-ouro/20 text-azul-faixa' : 'bg-linha text-fumaca' }}">{{ $evento->status() === 'proximo' ? 'Próximo' : 'Realizado' }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $evento->publicado ? 'Sim' : 'Não' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.eventos.edit', $evento) }}" aria-label="Editar {{ $evento->titulo }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.eventos.destroy', $evento)" titulo="Excluir evento?" :descricao="'O evento \'' . $evento->titulo . '\' será movido para a lixeira.'"  :alvo="'evento ' . $evento->titulo" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-paginacao :paginador="$eventos" />
    @endif
@endsection
