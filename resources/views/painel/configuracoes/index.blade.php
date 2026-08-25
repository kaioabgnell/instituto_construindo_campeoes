@extends('layouts.painel')
@section('titulo', 'Configurações')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Configurações" />

    @if($placeholders > 0)
        <div class="p-4 rounded bg-ouro/15 border border-ouro/40 text-azul-faixa text-sm font-semibold flex items-center gap-2">
            <x-icone nome="triangle-exclamation" classe="w-4 h-4 shrink-0" />
            {{ $placeholders }} {{ Str::plural('campo', $placeholders) }} ainda com dado de exemplo (placeholder). Substitua antes de publicar o site.
        </div>
    @endif

    <div class="flex gap-1 border-b border-linha overflow-x-auto">
        @foreach($grupos as $grupo)
            <a href="{{ route('painel.configuracoes.index', ['grupo' => $grupo]) }}" @if($grupoAtivo===$grupo) aria-current="page" @endif class="px-4 py-2.5 text-sm font-semibold border-b-2 -mb-px whitespace-nowrap {{ $grupoAtivo===$grupo ? 'border-ouro text-azul-faixa' : 'border-transparent text-fumaca hover:text-azul-faixa' }}">{{ $rotulosGrupo[$grupo] }}</a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <form method="POST" action="{{ route('painel.configuracoes.update') }}" class="{{ $grupoAtivo === 'pix' ? 'lg:col-span-8' : 'lg:col-span-12' }} bg-white border border-linha rounded p-6 space-y-5">
            @csrf @method('PUT')
            <input type="hidden" name="grupo" value="{{ $grupoAtivo }}">

            @foreach($campos as $campo)
                <div>
                    <label for="campo-{{ $campo->chave }}" class="block text-sm font-semibold text-grafite mb-1.5">{{ $campo->rotulo }}</label>
                    @if($campo->tipo === 'textarea')
                        <textarea id="campo-{{ $campo->chave }}" name="{{ $campo->chave }}" rows="3" class="w-full px-3.5 py-2.5 rounded border border-linha text-sm">{{ old($campo->chave, $campo->valor) }}</textarea>
                    @else
                        <input type="{{ in_array($campo->tipo, ['email','tel','url']) ? $campo->tipo : 'text' }}" id="campo-{{ $campo->chave }}" name="{{ $campo->chave }}" value="{{ old($campo->chave, $campo->valor) }}" class="w-full px-3.5 py-2.5 rounded border border-linha text-sm">
                    @endif
                    @if($campo->ajuda)<p class="text-xs {{ str_contains($campo->ajuda, 'PLACEHOLDER') ? 'text-ouro-escuro font-semibold' : 'text-fumaca' }} mt-1">{{ $campo->ajuda }}</p>@endif
                </div>
            @endforeach

            <x-botao tipo="submit" variante="primario">Salvar</x-botao>
        </form>

        @if($grupoAtivo === 'pix' && $qrCodeSvg)
            <div class="lg:col-span-4">
                <div class="bg-white border border-linha rounded p-6 text-center space-y-3 sticky top-6">
                    <p class="eyebrow text-fumaca justify-center text-[10px]">Pré-visualização</p>
                    <div class="flex justify-center">{!! $qrCodeSvg !!}</div>
                    <p class="text-xs text-fumaca">Regerado automaticamente ao salvar.</p>
                </div>
            </div>
        @endif
    </div>
@endsection
