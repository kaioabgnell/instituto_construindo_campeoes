@extends('layouts.painel')
@section('titulo', 'Banners')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Banners" novo-rotulo="Novo banner" :novo-url="route('painel.banners.create')" />

    @if($banners->isEmpty())
        <x-estado-vazio icone="images" titulo="Nenhum banner cadastrado. A home usará o banner padrão." acao-rotulo="+ Novo banner" :acao-url="route('painel.banners.create')" />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Lista de banners da home</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Miniatura</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Título</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Tipo</th>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ativo</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($banners as $banner)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3">
                                @if($banner->imagem || $banner->poster)
                                    <img src="/midia/{{ $banner->imagem ?? $banner->poster }}" alt="" class="w-12 h-12 rounded object-cover">
                                @else
                                    <div class="w-12 h-12 rounded bg-giz flex items-center justify-center text-fumaca"><x-icone nome="image" classe="w-4 h-4" /></div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold max-w-xs truncate">{{ $banner->titulo }}</td>
                            <td class="px-4 py-3 capitalize">{{ $banner->tipo }}</td>
                            <td class="px-4 py-3"><x-painel.estado-toggle :ativo="$banner->ativo" :url="route('painel.banners.alternar', $banner)" rotulo="Ativar/desativar banner" /></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('painel.banners.edit', $banner) }}" aria-label="Editar {{ $banner->titulo }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                                    <x-painel.botao-excluir :url="route('painel.banners.destroy', $banner)" titulo="Excluir banner?" :descricao="'O banner \'' . $banner->titulo . '\' será removido. Esta ação não pode ser desfeita.'"  :alvo="'banner ' . $banner->titulo" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-paginacao :paginador="$banners" />
    @endif
@endsection
