@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes()]) }}>
        @if($icone)<x-icone :nome="$icone" classe="w-4 h-4" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $tipo }}" {{ $attributes->merge(['class' => $classes()]) }}>
        @if($icone)<x-icone :nome="$icone" classe="w-4 h-4" />@endif
        {{ $slot }}
    </button>
@endif
