@extends('layouts.painel')
@section('titulo', 'Textos Institucionais')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Textos Institucionais" />
    <p class="text-sm text-fumaca -mt-4">Estes 13 blocos são fixos — apenas o conteúdo pode ser editado.</p>

    <div class="overflow-x-auto rounded border border-linha bg-white">
        <table class="min-w-full divide-y divide-linha text-sm">
            <caption class="sr-only">Lista de textos institucionais</caption>
            <thead class="bg-giz"><tr>
                <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Título</th>
                <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Onde aparece</th>
                <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Atualizado</th>
                <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
            </tr></thead>
            <tbody class="divide-y divide-linha">
                @foreach($textos as $texto)
                    <tr class="hover:bg-giz/60">
                        <td class="px-4 py-3 font-semibold">{{ $texto->titulo }}</td>
                        <td class="px-4 py-3 text-fumaca text-xs">{{ $ondeAparece[$texto->chave] ?? '—' }}</td>
                        <td class="px-4 py-3 text-right text-fumaca tabular-nums">{{ $texto->updated_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('painel.textos.edit', $texto) }}" aria-label="Editar {{ $texto->titulo }}" class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-verde-fundo hover:bg-verde-campo/10"><x-icone nome="pen-to-square" classe="w-4 h-4" /></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
