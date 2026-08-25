@props(['icone' => 'inbox', 'titulo', 'acaoRotulo' => null, 'acaoUrl' => null])
<div class="text-center py-16 px-6">
    <div class="w-14 h-14 mx-auto rounded-full bg-linha/60 flex items-center justify-center text-fumaca mb-4">
        <x-icone :nome="$icone" classe="w-6 h-6" />
    </div>
    <p class="text-fumaca">{{ $titulo }}</p>
    @if($acaoRotulo && $acaoUrl)
        <div class="mt-4">
            <x-botao :href="$acaoUrl" variante="secundario" tamanho="sm">{{ $acaoRotulo }}</x-botao>
        </div>
    @endif
</div>
