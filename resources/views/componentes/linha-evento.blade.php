@props(['evento'])
@php $proximo = $evento->status() === 'proximo'; @endphp
<a href="{{ route('eventos.show', $evento) }}" class="flex items-start gap-5 py-6 group">
    <div class="shrink-0 w-16 text-center rounded py-2 {{ $proximo ? 'bg-azul-faixa text-white' : 'bg-linha text-fumaca' }}">
        <div class="font-display font-extrabold text-2xl tabular-nums" style="font-stretch: 120%">{{ $evento->data_inicio->format('d') }}</div>
        <div class="text-[10px] font-util font-semibold uppercase tracking-wider">{{ $evento->data_inicio->translatedFormat('M') }}</div>
    </div>
    <div class="flex-1 min-w-0 space-y-1">
        <div class="flex items-center gap-2 flex-wrap">
            <h3 class="text-lg group-hover:text-verde-fundo transition-colors duration-150">{{ $evento->titulo }}</h3>
            <span class="px-2 py-0.5 rounded-full text-[11px] font-util font-semibold {{ $proximo ? 'bg-ouro text-azul-faixa' : 'bg-linha text-fumaca' }}">{{ $proximo ? 'Próximo' : 'Realizado' }}</span>
        </div>
        <p class="text-sm text-fumaca flex items-center gap-1.5"><x-icone nome="location-dot" classe="w-3.5 h-3.5" /> {{ $evento->local_nome }} &middot; {{ $evento->cidade }}/{{ $evento->uf }}</p>
        <p class="text-sm text-fumaca flex items-center gap-1.5">
            <x-icone nome="clock" classe="w-3.5 h-3.5" />
            @unless($evento->dia_inteiro)<time datetime="{{ $evento->data_inicio->toIso8601String() }}">{{ $evento->data_inicio->format('H\hi') }}</time>@endunless
            &middot; {{ $evento->gratuito ? 'Gratuito' : 'Pago' }}
            @if($evento->tipoEvento) &middot; {{ $evento->tipoEvento->nome }} @endif
        </p>
        <p class="text-sm text-fumaca line-clamp-1">{{ $evento->resumo }}</p>
    </div>
    <span class="hidden md:inline-flex items-center gap-2 font-util font-semibold text-sm text-verde-fundo shrink-0 self-center">
        Detalhes <x-icone nome="arrow-right" classe="w-4 h-4" />
    </span>
</a>
