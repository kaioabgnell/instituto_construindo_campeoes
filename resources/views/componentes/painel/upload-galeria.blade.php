@props(['tipo', 'id', 'imagens'])
<div class="space-y-4">
    @if($imagens->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach($imagens as $imagem)
                <div class="relative group border border-linha rounded overflow-hidden">
                    <img src="/midia/{{ $imagem->caminho }}" alt="{{ $imagem->alt }}" class="w-full aspect-square object-cover">
                    <div class="absolute inset-x-0 bottom-0 bg-azul-noite/70 flex items-center justify-between px-1.5 py-1">
                        <div class="flex gap-0.5">
                            <button type="button" data-mover-imagem="cima" data-imagem-id="{{ $imagem->id }}" aria-label="Mover para cima" class="text-white w-6 h-6 flex items-center justify-center hover:bg-white/20 rounded disabled:opacity-30" @if($loop->first) disabled @endif>
                                <x-icone nome="chevron-right" classe="w-3 h-3 -rotate-90" />
                            </button>
                            <button type="button" data-mover-imagem="baixo" data-imagem-id="{{ $imagem->id }}" aria-label="Mover para baixo" class="text-white w-6 h-6 flex items-center justify-center hover:bg-white/20 rounded disabled:opacity-30" @if($loop->last) disabled @endif>
                                <x-icone nome="chevron-right" classe="w-3 h-3 rotate-90" />
                            </button>
                        </div>
                        <form method="POST" action="{{ route('painel.imagens.destroy', $imagem) }}" onsubmit="return confirm('Remover esta imagem da galeria?')">
                            @csrf @method('DELETE')
                            <button type="submit" aria-label="Remover imagem" class="text-white w-6 h-6 flex items-center justify-center hover:bg-erro/60 rounded"><x-icone nome="trash" classe="w-3 h-3" /></button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <form id="form-reordenar-{{ $tipo }}-{{ $id }}" method="POST" action="{{ route('painel.imagens.reordenar') }}" class="hidden">
            @csrf
            @foreach($imagens as $imagem)
                <input type="hidden" name="ids[]" value="{{ $imagem->id }}">
            @endforeach
        </form>
    @else
        <x-estado-vazio icone="images" titulo="Nenhuma imagem adicionada ainda." />
    @endif

    <div x-data="{ arquivos: [] }" class="border-2 border-dashed border-linha rounded p-5">
        <form method="POST" action="{{ route('painel.imagens.store', [$tipo, $id]) }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <label class="block text-sm font-semibold text-verde-fundo cursor-pointer text-center">
                + Adicionar imagens
                <input type="file" name="imagens[]" multiple accept="image/jpeg,image/png,image/webp,image/avif" class="sr-only"
                    @change="arquivos = Array.from($event.target.files)">
            </label>
            <template x-for="(arquivo, indice) in arquivos" :key="indice">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-fumaca truncate w-24 shrink-0" x-text="arquivo.name"></span>
                    <input type="text" :name="`alts[${indice}]`" placeholder="Descreva a imagem…" required class="flex-1 px-2 py-1.5 text-xs border border-linha rounded">
                </div>
            </template>
            <button type="submit" x-show="arquivos.length" x-cloak class="w-full px-4 py-2 rounded bg-azul-faixa text-white text-sm font-semibold">Enviar imagens</button>
        </form>
    </div>
</div>
