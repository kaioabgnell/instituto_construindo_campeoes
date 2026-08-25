@extends('layouts.painel')
@section('titulo', 'Depoimentos')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Depoimentos" novo-rotulo="Novo depoimento" :novo-url="route('painel.depoimentos.create')" />

    @if($depoimentos->isEmpty())
        <x-estado-vazio icone="quote-left" titulo="Nenhum depoimento cadastrado." acao-rotulo="+ Novo depoimento" :acao-url="route('painel.depoimentos.create')" />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Lista de depoimentos</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Foto</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Nome</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Papel</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Trecho</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ativo</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($depoimentos as $depoimento)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3">
                                @if($depoimento->foto)<img src="/midia/{{ $depoimento->foto }}" alt="" class="w-10 h-10 rounded-full object-cover">
                                @else<div class="w-10 h-10 rounded-full bg-azul-faixa text-white flex items-center justify-center text-xs font-semibold">{{ mb_substr($depoimento->nome,0,1) }}</div>@endif
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ $depoimento->nome }}</td>
                            <td class="px-4 py-3">{{ $depoimento->papel }}</td>
                            <td class="px-4 py-3 max-w-xs truncate text-fumaca" title="{{ $depoimento->texto }}">{{ $depoimento->texto }}</td>
                            <td class="px-4 py-3"><x-painel.estado-toggle :ativo="$depoimento->ativo" :url="route('painel.depoimentos.alternar', $depoimento)" rotulo="Ativar/desativar depoimento" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.depoimentos.edit', $depoimento) }}" aria-label="Editar {{ $depoimento->nome }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.depoimentos.destroy', $depoimento)" titulo="Excluir depoimento?" :descricao="'O depoimento de \'' . $depoimento->nome . '\' será removido. Esta ação não pode ser desfeita.'"  :alvo="'depoimento de ' . $depoimento->nome" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-paginacao :paginador="$depoimentos" />
    @endif
@endsection
