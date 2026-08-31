@php
    $cfg = fn($chave, $padrao = '') => \App\Models\Configuracao::valor($chave, $padrao);
@endphp
<footer class="bg-azul-noite text-white">
    <div class="faixa faixa--ouro"></div>

    <div class="max-w-wrap mx-auto px-5 md:px-8 py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
        <div class="stack space-y-4">
            <img src="/estaticos/img/logo-quadrada.webp" alt="Instituto Construindo Campeões" width="192" height="128" class="logo-branca h-28 md:h-32 w-auto" loading="lazy">
            <p class="font-body italic text-white/70">{{ config('instituto.slogan') }}</p>
            <div class="flex items-center gap-3 pt-2">
                @foreach([
                    ['rede_instagram', 'instagram', 'Instagram'],
                    ['rede_facebook', 'facebook-f', 'Facebook'],
                    ['rede_youtube', 'youtube', 'YouTube'],
                    ['rede_linkedin', 'linkedin-in', 'LinkedIn'],
                ] as [$chave, $icone, $rotulo])
                    @if($cfg($chave))
                        <a href="{{ $cfg($chave) }}" target="_blank" rel="noopener" aria-label="{{ $rotulo }}" class="w-9 h-9 rounded-full border border-white/20 flex items-center justify-center hover:bg-white/10 transition-colors duration-150">
                            <x-icone :nome="$icone" classe="w-4 h-4" />
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <nav aria-label="Navegação do rodapé" class="stack space-y-3">
            <p class="eyebrow text-ouro">Navegação</p>
            <a href="{{ route('home') }}" class="block text-white/80 hover:text-white">Home</a>
            <a href="{{ route('sobre') }}" class="block text-white/80 hover:text-white">Sobre Nós</a>
            <a href="{{ route('projetos.index') }}" class="block text-white/80 hover:text-white">Projetos e Eventos</a>
            <a href="{{ route('noticias.index') }}" class="block text-white/80 hover:text-white">Notícias</a>
            <a href="{{ route('contato.index') }}" class="block text-white/80 hover:text-white">Contato</a>
            <a href="{{ route('privacidade') }}" class="block text-white/80 hover:text-white">Política de Privacidade</a>
        </nav>

        <div class="stack space-y-3">
            <p class="eyebrow text-ouro">Contato</p>
            <address class="not-italic text-white/80">{{ $cfg('contato_endereco') }}<br>{{ $cfg('contato_cidade') }}/{{ $cfg('contato_uf') }}</address>
            <a href="tel:{{ preg_replace('/\D/', '', $cfg('contato_telefone')) }}" class="block text-white/80 hover:text-white">{{ $cfg('contato_telefone') }}</a>
            <a href="mailto:{{ $cfg('contato_email') }}" class="block text-white/80 hover:text-white break-words">{{ $cfg('contato_email') }}</a>
        </div>

        <div class="stack space-y-3">
            <p class="eyebrow text-ouro">Apoie</p>
            <p class="text-white/80 text-sm">Chave PIX</p>
            <p class="font-util text-sm break-all">{{ $cfg('pix_chave') }}</p>
            <x-botao :href="route('doe')" variante="claro" tamanho="sm" icone="hand-holding-heart">Doar agora</x-botao>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="max-w-wrap mx-auto px-5 md:px-8 py-5 text-xs text-white/50 font-util">
            &copy; {{ now()->year }} Instituto Construindo Campeões &middot; CNPJ {{ $cfg('contato_cnpj') }} &middot; Todos os direitos reservados.
        </div>
    </div>
</footer>
