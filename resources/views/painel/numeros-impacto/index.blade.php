@extends('layouts.painel')
@section('titulo', 'Números de Impacto')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Números de Impacto" novo-rotulo="Novo número" :novo-url="route('painel.numeros-impacto.create')" />

    @if($numeros->isEmpty())
        <x-estado-vazio icone="trophy" titulo="Nenhum número cadastrado." acao-rotulo="+ Novo número" :acao-url="route('painel.numeros-impacto.create')" />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Lista de números de impacto</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ícone</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Valor</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Rótulo</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ativo</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($numeros as $numero)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3"><x-icone :nome="$numero->icone" classe="w-5 h-5 text-verde-fundo" /></td>
                            <td class="px-4 py-3 text-right font-semibold tabular-nums">{{ $numero->prefixo }}{{ number_format($numero->valor,0,',','.') }} {{ $numero->sufixo }}</td>
                            <td class="px-4 py-3">{{ $numero->rotulo }}</td>
                            <td class="px-4 py-3"><x-painel.estado-toggle :ativo="$numero->ativo" :url="route('painel.numeros-impacto.alternar', $numero)" rotulo="Ativar/desativar número" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.numeros-impacto.edit', $numero) }}" aria-label="Editar {{ $numero->rotulo }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.numeros-impacto.destroy', $numero)" titulo="Excluir número?" :descricao="'O número \'' . $numero->rotulo . '\' será removido. Esta ação não pode ser desfeita.'"  :alvo="'número ' . $numero->rotulo" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
