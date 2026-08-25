@props(['n' => 1, 'pilar' => null])
<span class="grau" aria-hidden="true">
    @for($i = 0; $i < $n; $i++)
        <i></i>
    @endfor
</span>
<span class="sr-only">Pilar {{ $n }} de 4 @if($pilar) — {{ $pilar }} @endif</span>
