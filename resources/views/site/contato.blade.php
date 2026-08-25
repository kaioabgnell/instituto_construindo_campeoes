@extends('layouts.site')

@section('conteudo')
    <x-faixa-pagina eyebrow="Fale com a gente" titulo="Contato" :migalhas="[
        ['nome' => 'Home', 'url' => route('home')],
        ['nome' => 'Contato'],
    ]" />

    <section class="sec py-16 md:py-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-7">
                @if(session('sucesso'))
                    <div role="status" aria-live="polite" class="mb-6 p-4 rounded bg-verde-campo/10 border border-verde-campo/30 text-verde-fundo font-util text-sm flex items-center gap-2">
                        <x-icone nome="circle-check" classe="w-4 h-4 shrink-0" /> {{ session('sucesso') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contato.store') }}" class="space-y-5" id="form-contato">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <x-campo-formulario nome="nome" rotulo="Nome" obrigatorio autocomplete="name" />
                        <x-campo-formulario nome="email" rotulo="E-mail" tipo="email" obrigatorio autocomplete="email" spellcheck="false" />
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <x-campo-formulario nome="telefone" rotulo="Telefone" tipo="tel" autocomplete="tel-national" ajuda="Formato: (62) 90000-0000" />
                        <div>
                            <label for="campo-assunto" class="block text-sm font-util font-semibold text-grafite mb-1.5">Assunto<span aria-hidden="true" class="text-erro"> *</span><span class="sr-only"> (obrigatório)</span></label>
                            <select id="campo-assunto" name="assunto" required autocomplete="off" class="w-full px-4 py-3 rounded border border-linha bg-white text-grafite focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro font-body {{ $errors->has('assunto') ? '!border-erro' : '' }}">
                                <option value="">Selecione…</option>
                                @foreach($assuntos as $assunto)
                                    <option value="{{ $assunto }}" @selected(old('assunto')===$assunto)>{{ $assunto }}</option>
                                @endforeach
                            </select>
                            @error('assunto')<p class="text-xs text-erro mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <x-campo-formulario nome="mensagem" rotulo="Mensagem" tipo="textarea" obrigatorio ajuda="Mínimo de 10 caracteres." />

                    {{-- Honeypot --}}
                    <div style="position:absolute; left:-9999px" aria-hidden="true">
                        <label for="site_web">Não preencher</label>
                        <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
                    </div>
                    <input type="hidden" name="iniciado_em" value="{{ $formularioIniciadoEm }}">

                    <div class="flex items-start gap-3">
                        <input type="checkbox" id="consentimento" name="consentimento" required class="w-5 h-5 mt-0.5 accent-verde-campo {{ $errors->has('consentimento') ? 'outline outline-2 outline-erro' : '' }}">
                        <label for="consentimento" class="text-sm text-fumaca">Concordo com a <a href="{{ route('privacidade') }}" class="text-verde-fundo underline underline-offset-2">Política de Privacidade</a>.<span class="sr-only"> (obrigatório)</span></label>
                    </div>
                    @error('consentimento')<p class="text-xs text-erro -mt-3">{{ $message }}</p>@enderror

                    <x-botao tipo="submit" variante="primario" tamanho="lg" icone="paper-plane">Enviar mensagem</x-botao>
                </form>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white border border-linha rounded p-6 space-y-5">
                    <div class="flex gap-3">
                        <x-icone nome="location-dot" classe="w-5 h-5 text-verde-fundo shrink-0 mt-0.5" />
                        <div>
                            <p class="font-util font-semibold text-sm">Endereço</p>
                            <address class="not-italic text-sm text-fumaca">{{ \App\Models\Configuracao::valor('contato_endereco') }}<br>{{ \App\Models\Configuracao::valor('contato_cidade') }}/{{ \App\Models\Configuracao::valor('contato_uf') }}</address>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <x-icone nome="phone" classe="w-5 h-5 text-verde-fundo shrink-0 mt-0.5" />
                        <div>
                            <p class="font-util font-semibold text-sm">Telefone</p>
                            <a href="tel:{{ preg_replace('/\D/', '', \App\Models\Configuracao::valor('contato_telefone')) }}" class="text-sm text-fumaca hover:text-verde-fundo">{{ \App\Models\Configuracao::valor('contato_telefone') }}</a>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <x-icone nome="envelope" classe="w-5 h-5 text-verde-fundo shrink-0 mt-0.5" />
                        <div>
                            <p class="font-util font-semibold text-sm">E-mail</p>
                            <a href="mailto:{{ \App\Models\Configuracao::valor('contato_email') }}" class="text-sm text-fumaca hover:text-verde-fundo break-words">{{ \App\Models\Configuracao::valor('contato_email') }}</a>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <x-icone nome="clock" classe="w-5 h-5 text-verde-fundo shrink-0 mt-0.5" />
                        <div>
                            <p class="font-util font-semibold text-sm">Horário</p>
                            <p class="text-sm text-fumaca">{{ \App\Models\Configuracao::valor('contato_horario') }}</p>
                        </div>
                    </div>
                    <x-botao :href="'https://wa.me/'.\App\Models\Configuracao::valor('whatsapp_numero')" variante="secundario" class="w-full" icone="whatsapp">Falar no WhatsApp</x-botao>
                </div>
            </div>
        </div>

        @if($mapa = \App\Models\Configuracao::valor('mapa_embed_url'))
        <div class="max-w-wrap mx-auto px-5 md:px-8 mt-4">
            <div
                x-data="{ carregado: $store.ui.analiseSelecionada || document.cookie.includes('icc_consentimento=1') }"
                class="relative h-[420px] rounded overflow-hidden bg-giz border border-linha flex items-center justify-center"
            >
                <template x-if="!carregado">
                    <button type="button" @click="carregado = true" class="flex flex-col items-center gap-2 text-fumaca font-util font-semibold">
                        <x-icone nome="location-dot" classe="w-8 h-8" />
                        Carregar mapa
                    </button>
                </template>
                <template x-if="carregado">
                    <iframe src="{{ $mapa }}" title="Localização do Instituto Construindo Campeões" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full h-full border-0"></iframe>
                </template>
            </div>
        </div>
        @endif
    </section>
@endsection
