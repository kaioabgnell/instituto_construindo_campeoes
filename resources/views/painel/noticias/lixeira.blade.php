@extends('layouts.painel')
@section('titulo', 'Lixeira — Notícias')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Lixeira — Notícias" :migalhas="['Notícias']" />
    <a href="{{ route('painel.noticias.index') }}" class="text-sm text-verde-fundo font-semibold -mt-4 inline-block">&larr; Voltar para notícias</a>

    @if($noticias->isEmpty())
        <x-estado-vazio icone="trash" titulo="A lixeira está vazia." />
    @else
        <div class="overflow-x-auto rounded border border-linha bg-white">
            <table class="min-w-full divide-y divide-linha text-sm">
                <caption class="sr-only">Notícias excluídas</caption>
                <thead class="bg-giz"><tr>
                    <th scope="col" class="px-4 py-3 text-left font-semibold uppercase tracking-wider text-[11px] text-fumaca">Título</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Excluída em</th>
                    <th scope="col" class="px-4 py-3 text-right font-semibold uppercase tracking-wider text-[11px] text-fumaca">Ações</th>
                </tr></thead>
                <tbody class="divide-y divide-linha">
                    @foreach($noticias as $noticia)
                        <tr class="hover:bg-giz/60">
                            <td class="px-4 py-3 font-semibold">{{ $noticia->titulo }}</td>
                            <td class="px-4 py-3 text-right text-fumaca tabular-nums">{{ $noticia->deleted_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('painel.noticias.restaurar', $noticia->id) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded border border-linha text-xs font-semibold hover:bg-giz">Restaurar</button>
                                    </form>
                                    <form method="POST" action="{{ route('painel.noticias.excluir-definitivamente', $noticia->id) }}" onsubmit="return confirm('Excluir definitivamente? Esta ação não pode ser desfeita.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded border border-erro/30 text-erro text-xs font-semibold hover:bg-erro/10">Excluir definitivamente</button>
                                    </form>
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
