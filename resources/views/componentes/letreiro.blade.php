@props(['texto', 'repeticoes' => 6, 'duracao' => 56])
{{-- Texto em loop, puramente decorativo — some para leitor de tela e não intercepta clique --}}
<div {{ $attributes->merge(['class' => 'pointer-events-none absolute inset-0 flex items-center overflow-hidden select-none']) }} aria-hidden="true">
    <div class="letreiro-trilha flex" style="--letreiro-duracao: {{ $duracao }}s">
        @for ($metade = 0; $metade < 2; $metade++)
            <div class="flex items-center shrink-0">
                @for ($i = 0; $i < $repeticoes; $i++)
                    <span class="letreiro-texto">{{ $texto }}</span>
                @endfor
            </div>
        @endfor
    </div>
</div>
