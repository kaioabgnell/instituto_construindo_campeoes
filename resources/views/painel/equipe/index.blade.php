@extends('layouts.painel')
@section('titulo', 'Equipe')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Equipe" novo-rotulo="Novo membro" :novo-url="route('painel.equipe.create')" />

    @if($membros->isEmpty())
        <x-estado-vazio icone="users" titulo="Nenhum membro cadastrado." acao-rotulo="+ Novo membro" :acao-url="route('painel.equipe.create')" />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Lista de membros da equipe</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Foto</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Nome</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Cargo</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Tipo</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ativo</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($membros as $membro)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3">
                                @if($membro->foto)<img src="/midia/{{ $membro->foto }}" alt="" class="w-10 h-10 rounded-full object-cover">
                                @else<div class="w-10 h-10 rounded-full bg-azul-faixa text-white flex items-center justify-center text-xs font-semibold">{{ $membro->iniciais() }}</div>@endif
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ $membro->nome }}</td>
                            <td class="px-4 py-3">{{ $membro->cargo }}</td>
                            <td class="px-4 py-3 capitalize">{{ $membro->tipo }}</td>
                            <td class="px-4 py-3"><x-painel.estado-toggle :ativo="$membro->ativo" :url="route('painel.equipe.alternar', $membro)" rotulo="Ativar/desativar membro" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.equipe.edit', $membro) }}" aria-label="Editar {{ $membro->nome }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.equipe.destroy', $membro)" titulo="Excluir membro?" :descricao="'\'' . $membro->nome . '\' será removido da equipe. Esta ação não pode ser desfeita.'"  :alvo="'membro ' . $membro->nome" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-paginacao :paginador="$membros" />
    @endif
@endsection
