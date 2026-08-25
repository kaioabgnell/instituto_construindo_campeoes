@props(['depoimentos'])
<div x-data="{ ativo: 0, total: {{ $depoimentos->count() }} }" class="relative">
    <div class="overflow-hidden">
        <div class="flex transition-transform duration-300 ease-faixa" :style="`transform: translateX(-${ativo * 100}%)`">
            @foreach($depoimentos as $depoimento)
                <div class="w-full shrink-0 px-2">
                    <div class="bg-white border border-linha rounded p-8 h-full flex flex-col gap-4">
                        <x-icone nome="quote-left" classe="w-8 h-8 text-ouro/40" />
                        <p class="text-fumaca leading-relaxed flex-1">{{ $depoimento->texto }}</p>
                        <div class="flex items-center gap-3 pt-2">
                            @if($depoimento->foto)
                                <img src="/midia/{{ $depoimento->foto }}" alt="" width="56" height="56" class="w-14 h-14 rounded-full object-cover" loading="lazy">
                            @else
                                <div class="w-14 h-14 rounded-full bg-azul-faixa text-white flex items-center justify-center font-util font-semibold">{{ mb_substr($depoimento->nome, 0, 1) }}</div>
                            @endif
                            <div>
                                <p class="font-util font-semibold text-sm text-grafite">{{ $depoimento->nome }}</p>
                                <p class="text-xs text-fumaca">{{ $depoimento->papel }} @if($depoimento->cidade) &middot; {{ $depoimento->cidade }} @endif</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @if($depoimentos->count() > 1)
        <div class="flex items-center justify-center gap-2 mt-6" role="tablist" aria-label="Depoimentos">
            @foreach($depoimentos as $indice => $depoimento)
                <button
                    type="button"
                    role="tab"
                    @click="ativo = {{ $indice }}"
                    :aria-selected="(ativo === {{ $indice }}).toString()"
                    :class="ativo === {{ $indice }} ? 'bg-azul-faixa w-6' : 'bg-linha w-2'"
                    class="h-2 rounded-full transition-all duration-200"
                    aria-label="Depoimento {{ $indice + 1 }} de {{ $depoimentos->count() }}"
                ></button>
            @endforeach
        </div>
    @endif
</div>
