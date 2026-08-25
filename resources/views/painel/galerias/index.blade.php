@extends('layouts.painel')
@section('titulo', 'Galerias')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Galerias" novo-rotulo="Nova galeria" :novo-url="route('painel.galerias.create')" />

    @if($galerias->isEmpty())
        <x-estado-vazio icone="image" titulo="Nenhuma galeria cadastrada." acao-rotulo="+ Nova galeria" :acao-url="route('painel.galerias.create')" />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Lista de galerias</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Miniatura</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Título</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Contexto</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Fotos</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ativo</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($galerias as $galeria)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3">
                                @if($galeria->imagens->first())
                                    <img src="/midia/{{ $galeria->imagens->first()->caminho }}" alt="" class="w-12 h-12 rounded object-cover">
                                @else
                                    <div class="w-12 h-12 rounded bg-giz flex items-center justify-center text-fumaca"><x-icone nome="image" classe="w-4 h-4" /></div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ $galeria->titulo }}</td>
                            <td class="px-4 py-3 capitalize">{{ $galeria->contexto }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">{{ $galeria->imagens_count }}</td>
                            <td class="px-4 py-3"><x-painel.estado-toggle :ativo="$galeria->ativo" :url="route('painel.galerias.alternar', $galeria)" rotulo="Ativar/desativar galeria" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.galerias.edit', $galeria) }}" aria-label="Editar {{ $galeria->titulo }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.galerias.destroy', $galeria)" titulo="Excluir galeria?" :descricao="'A galeria \'' . $galeria->titulo . '\' e suas fotos serão removidas. Esta ação não pode ser desfeita.'"  :alvo="'galeria ' . $galeria->titulo" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-paginacao :paginador="$galerias" />
    @endif
@endsection
