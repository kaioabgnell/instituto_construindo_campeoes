@extends('layouts.painel')
@section('titulo', 'Projetos')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Projetos" novo-rotulo="Novo projeto" :novo-url="route('painel.projetos.create')" />
    <a href="{{ route('painel.projetos.lixeira') }}" class="text-sm text-fumaca hover:text-erro font-semibold -mt-4 inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" aria-hidden="true"><use href="/icons/sprite.svg#trash"></use></svg> Lixeira</a>


    <form method="GET" class="flex flex-wrap gap-3">
        <input type="search" name="busca" value="{{ request('busca') }}" placeholder="Buscar…" autocomplete="off" class="px-3 py-2 rounded border border-linha text-sm flex-1 min-w-[200px]">
        <select name="pilar" onchange="this.form.submit()" class="px-3 py-2 rounded border border-linha text-sm bg-white">
            <option value="">Todos os pilares</option>
            @foreach(config('instituto.pilares') as $pilar)
                <option value="{{ $pilar }}" @selected(request('pilar')===$pilar)>{{ config("instituto.pilares_rotulo.{$pilar}") }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded border border-azul-faixa text-azul-faixa text-sm font-semibold">Filtrar</button>
    </form>

    @if($projetos->isEmpty())
        <x-estado-vazio icone="diagram-project" titulo="Nenhum projeto cadastrado." acao-rotulo="+ Novo projeto" :acao-url="route('painel.projetos.create')" />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Lista de projetos</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Capa</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Título</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Pilar</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Status</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Destaque</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Beneficiados</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($projetos as $projeto)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3"><img src="/midia/{{ $projeto->imagem_capa }}" alt="" class="w-12 h-12 rounded object-cover"></td>
                            <td class="px-4 py-3 font-semibold max-w-xs truncate" title="{{ $projeto->titulo }}">{{ $projeto->titulo }}</td>
                            <td class="px-4 py-3">{{ $projeto->pilarRotulo() }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $projeto->status === 'ativo' ? 'text-verde-fundo' : 'text-fumaca' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $projeto->status === 'ativo' ? 'bg-verde-campo' : 'bg-fumaca' }}"></span>
                                    {{ $projeto->status === 'ativo' ? 'Ativo' : 'Concluído' }}
                                </span>
                            </td>
                            <td class="px-4 py-3"><x-painel.estado-toggle :ativo="$projeto->destaque" :url="route('painel.projetos.alternar', $projeto)" rotulo="Destacar na home" /></td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $projeto->beneficiados ? number_format($projeto->beneficiados, 0, ',', '.') : '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.projetos.edit', $projeto) }}" aria-label="Editar {{ $projeto->titulo }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.projetos.destroy', $projeto)" titulo="Excluir projeto?" :descricao="'O projeto \'' . $projeto->titulo . '\' será movido para a lixeira.'"  :alvo="'projeto ' . $projeto->titulo" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-paginacao :paginador="$projetos" />
    @endif
@endsection
