@props(['titulo', 'migalhas' => null, 'novoRotulo' => null, 'novoUrl' => null])
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        @if($migalhas)
            <nav class="text-xs text-fumaca font-util mb-1">
                @foreach($migalhas as $item)
                    {{ $item }}{{ !$loop->last ? ' › ' : '' }}
                @endforeach
            </nav>
        @endif
        <h1 class="text-2xl font-display font-extrabold" style="font-stretch: 118%">{{ $titulo }}</h1>
    </div>
    @if($novoRotulo && $novoUrl)
        <x-botao :href="$novoUrl" variante="primario" icone="plus">{{ $novoRotulo }}</x-botao>
    @endif
</div>
