@extends('layouts.painel')
@section('titulo', 'Contatos')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Contatos" />

    <form method="GET" class="flex flex-wrap gap-3">
        <input type="search" name="busca" value="{{ request('busca') }}" placeholder="Buscar por nome, e-mail ou mensagem…" autocomplete="off" class="px-3 py-2 rounded border border-linha text-sm flex-1 min-w-[240px]">
        <select name="situacao" onchange="this.form.submit()" class="px-3 py-2 rounded border border-linha text-sm bg-white">
            <option value="">Todas</option>
            <option value="nao-lidas" @selected(request('situacao')==='nao-lidas')>Não lidas</option>
            <option value="respondidas" @selected(request('situacao')==='respondidas')>Respondidas</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded border border-azul-faixa text-azul-faixa text-sm font-semibold">Filtrar</button>
        <a href="{{ route('painel.contatos.exportar', request()->query()) }}" class="ml-auto px-4 py-2 rounded bg-azul-faixa text-white text-sm font-semibold inline-flex items-center gap-2"><x-icone nome="download" classe="w-4 h-4" /> Exportar CSV</a>
    </form>

    @if($contatos->isEmpty())
        <x-estado-vazio icone="inbox" titulo="Nenhuma mensagem recebida ainda." />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Mensagens recebidas pelo formulário de contato</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca"></th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Nome</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">E-mail</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Assunto</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Data</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Situação</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($contatos as $contato)
                        <tr class="hover:bg-giz/60 {{ !$contato->lido ? 'font-semibold' : '' }}">
                            <td class="px-4 py-3">@if(!$contato->lido)<span class="w-2 h-2 rounded-full bg-ouro inline-block" aria-label="Não lida"></span>@endif</td>
                            <td class="px-4 py-3"><a href="{{ route('painel.contatos.show', $contato) }}" class="hover:text-verde-fundo">{{ $contato->nome }}</a></td>
                            <td class="px-4 py-3 font-normal text-fumaca">{{ $contato->email }}</td>
                            <td class="px-4 py-3 font-normal">{{ $contato->assunto }}</td>
                            <td class="px-4 py-3 text-right font-normal text-fumaca tabular-nums">{{ $contato->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 font-normal">
                                @if($contato->respondido)<span class="text-verde-fundo text-xs">Respondida</span>
                                @if(!$contato->email_entregue)<span class="block text-erro text-[10px]">E-mail não entregue</span>@endif
                                @elseif($contato->lido)<span class="text-fumaca text-xs">Lida</span>
                                @else<span class="text-ouro-escuro text-xs">Não lida</span>@endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.contatos.show', $contato) }}" aria-label="Ver mensagem de {{ $contato->nome }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="eye" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.contatos.destroy', $contato)" titulo="Excluir mensagem?" :descricao="'A mensagem de \'' . $contato->nome . '\' será removida. Esta ação não pode ser desfeita.'"  :alvo="'mensagem de ' . $contato->nome" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-paginacao :paginador="$contatos" />
    @endif
@endsection
