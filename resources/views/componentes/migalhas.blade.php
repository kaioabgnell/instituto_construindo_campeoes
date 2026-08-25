@props(['itens'])
<nav aria-label="Você está aqui" {{ $attributes->merge(['class' => 'text-xs font-util text-white/70']) }}>
    <ol class="flex items-center flex-wrap gap-1">
        @foreach($itens as $indice => $item)
            <li class="flex items-center gap-1">
                @if(!$loop->last)
                    <a href="{{ $item['url'] }}" class="hover:underline" style="color: inherit">{{ $item['nome'] }}</a>
                    <x-icone nome="chevron-right" classe="w-3 h-3 opacity-60" />
                @else
                    <span aria-current="page">{{ $item['nome'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
