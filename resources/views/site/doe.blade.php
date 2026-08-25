@extends('layouts.site')

@section('conteudo')
    <x-faixa-pagina eyebrow="Apoie" titulo="Doe" :migalhas="[
        ['nome' => 'Home', 'url' => route('home')],
        ['nome' => 'Doe'],
    ]" altura="py-16 md:py-24" />

    <section class="sec py-4 md:py-8">
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <p class="text-lg text-fumaca max-w-2xl">{{ \Illuminate\Support\Str::of($intro?->corpo ?? '')->stripTags() }}</p>
        </div>
    </section>

    <section class="sec py-14 md:py-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10">
            {{-- PIX --}}
            <div class="bg-white border border-linha rounded p-8 space-y-6">
                <div class="flex justify-center">
                    <div class="p-4 bg-white border border-linha rounded">
                        {!! $qrCodeSvg !!}
                    </div>
                </div>
                <div class="text-center space-y-1">
                    <p class="text-xs font-util text-fumaca uppercase tracking-wider">Chave PIX ({{ \App\Models\Configuracao::valor('pix_tipo') }})</p>
                    <input readonly value="{{ \App\Models\Configuracao::valor('pix_chave') }}" class="w-full text-center bg-transparent border-0 font-util font-semibold text-lg text-grafite focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro rounded" onclick="this.select()">
                </div>
                <div class="flex justify-center">
                    <button type="button" data-copiar="{{ \App\Models\Configuracao::valor('pix_chave') }}" data-copiado-rotulo="<span class='inline-flex items-center gap-2'>Copiado</span>" data-mensagem-copia="Chave PIX copiada." class="inline-flex items-center gap-2 px-6 py-3 rounded bg-ouro text-azul-faixa font-util font-semibold hover:bg-ouro-escuro">
                        <x-icone nome="copy" classe="w-4 h-4" /> Copiar chave PIX
                    </button>
                </div>
                <p class="text-center text-sm text-fumaca">Beneficiário: {{ \App\Models\Configuracao::valor('pix_beneficiario') }}</p>
            </div>

            {{-- Valores sugeridos --}}
            <div class="space-y-4">
                <h2 class="text-2xl">O que sua doação custeia</h2>
                <ul class="space-y-3">
                    @php
                        preg_match_all('/<li>(.*?)<\/li>/s', $impacto?->corpo ?? '', $itensImpacto);
                    @endphp
                    @foreach($itensImpacto[1] ?? [] as $item)
                        <li class="flex items-start gap-3 bg-white border border-linha rounded p-4">
                            <x-icone nome="heart" classe="w-4 h-4 text-ouro shrink-0 mt-1" />
                            <span class="text-sm text-fumaca">{!! $item !!}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Transferencia bancaria --}}
    <section class="sec py-14 md:py-20 bg-giz">
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-titulo-secao eyebrow="Outra opção" titulo="Transferência bancária" class="mb-8" />
            @php
                $dadosBancarios = "Banco: ".\App\Models\Configuracao::valor('banco_nome')."\nAgência: ".\App\Models\Configuracao::valor('banco_agencia')."\nConta: ".\App\Models\Configuracao::valor('banco_conta')." (".\App\Models\Configuracao::valor('banco_tipo').")\nTitular: ".\App\Models\Configuracao::valor('banco_titular')."\nCNPJ: ".\App\Models\Configuracao::valor('banco_cnpj');
            @endphp
            <div class="bg-white border border-linha rounded p-8 max-w-xl">
                <dl class="grid grid-cols-2 gap-4 text-sm mb-6">
                    <div><dt class="text-fumaca">Banco</dt><dd class="font-util font-semibold">{{ \App\Models\Configuracao::valor('banco_nome') }}</dd></div>
                    <div><dt class="text-fumaca">Agência</dt><dd class="font-util font-semibold">{{ \App\Models\Configuracao::valor('banco_agencia') }}</dd></div>
                    <div><dt class="text-fumaca">Conta</dt><dd class="font-util font-semibold">{{ \App\Models\Configuracao::valor('banco_conta') }} ({{ \App\Models\Configuracao::valor('banco_tipo') }})</dd></div>
                    <div><dt class="text-fumaca">Titular</dt><dd class="font-util font-semibold">{{ \App\Models\Configuracao::valor('banco_titular') }}</dd></div>
                    <div class="col-span-2"><dt class="text-fumaca">CNPJ</dt><dd class="font-util font-semibold">{{ \App\Models\Configuracao::valor('banco_cnpj') }}</dd></div>
                </dl>
                <button type="button" data-copiar="{{ $dadosBancarios }}" data-mensagem-copia="Dados bancários copiados." class="inline-flex items-center gap-2 px-6 py-3 rounded border-2 border-azul-faixa text-azul-faixa font-util font-semibold hover:bg-azul-faixa hover:text-white">
                    <x-icone nome="copy" classe="w-4 h-4" /> Copiar dados bancários
                </button>
            </div>
        </div>
    </section>

    {{-- Transparencia --}}
    <section class="sec py-14 md:py-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-titulo-secao eyebrow="Prestação de contas" titulo="Para onde vai sua doação" class="mb-8" />
            <div class="prosa">{!! $transparencia?->corpo !!}</div>
        </div>
    </section>

    {{-- Outras formas --}}
    <section class="relative py-20 md:py-28 overflow-hidden">
        <picture>
            <source type="image/avif" srcset="/estaticos/img/pilares/transformacao.avif">
            <img src="/estaticos/img/pilares/transformacao.jpg" alt="" width="1200" height="1500" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
        </picture>
        <div class="absolute inset-0 bg-azul-noite/78"></div>
        <div class="relative max-w-wrap mx-auto px-5 md:px-8 text-center space-y-6">
            <h2 class="text-white">Outras formas de ajudar</h2>
            <p class="text-white/85 max-w-xl mx-auto">Seja parceiro, doe materiais ou divulgue nosso trabalho. Toda ajuda conta.</p>
            <x-botao :href="'https://wa.me/'.\App\Models\Configuracao::valor('whatsapp_numero')" variante="claro" tamanho="lg" icone="whatsapp">Falar no WhatsApp</x-botao>
        </div>
    </section>
@endsection
