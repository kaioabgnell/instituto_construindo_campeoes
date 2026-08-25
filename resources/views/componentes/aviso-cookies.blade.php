<div
    x-data="{ painelAberto: false }"
    x-show="$store.ui.cookiesVisivel"
    x-cloak
    x-transition:enter="transition ease-faixa duration-300"
    x-transition:enter-start="translate-y-full opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    role="dialog"
    aria-labelledby="titulo-cookies"
    class="fixed inset-x-0 bottom-0 z-50 bg-azul-noite text-white"
    style="padding-bottom: env(safe-area-inset-bottom);"
>
    <div class="faixa faixa--ouro faixa--fina"></div>

    <div class="max-w-wrap mx-auto px-5 md:px-8 py-5" x-show="!painelAberto">
        <div class="flex flex-col md:flex-row md:items-center gap-4">
            <p id="titulo-cookies" class="text-sm text-white/85 flex-1">
                Este site usa cookies para funcionar e, com sua autorização, para entender como as páginas são usadas. Você escolhe.
                <a href="{{ route('privacidade') }}" class="text-ouro underline underline-offset-2">Política de Privacidade</a>
            </p>
            <div class="flex flex-wrap gap-3">
                <x-botao variante="fantasma" tamanho="sm" class="!text-white" @click="painelAberto = true">Gerenciar</x-botao>
                <x-botao variante="secundario" tamanho="sm" class="!border-white !text-white hover:!bg-white hover:!text-azul-faixa" @click="$store.ui.recusarCookies()">Recusar</x-botao>
                <x-botao variante="primario" tamanho="sm" @click="$store.ui.aceitarCookies()">Aceitar todos</x-botao>
            </div>
        </div>
    </div>

    <div class="max-w-wrap mx-auto px-5 md:px-8 py-5" x-show="painelAberto" x-cloak>
        <div class="space-y-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-util font-semibold text-sm">Necessários</p>
                    <p class="text-xs text-white/60">Sempre ativos — mantêm o site funcionando (sessão, segurança).</p>
                </div>
                <span class="text-xs font-util text-white/50 shrink-0 pt-1">Sempre ativo</span>
            </div>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-util font-semibold text-sm">Análise</p>
                    <p class="text-xs text-white/60">Nos ajuda a entender como as páginas são usadas (Google Analytics).</p>
                </div>
                <label class="inline-flex items-center gap-2 shrink-0 pt-1">
                    <span class="sr-only">Ativar cookies de análise</span>
                    <input type="checkbox" x-model="$store.ui.analiseSelecionada" class="w-5 h-5 accent-ouro">
                </label>
            </div>
            <div class="flex flex-wrap gap-3 pt-2">
                <x-botao variante="fantasma" tamanho="sm" class="!text-white" @click="painelAberto = false">Voltar</x-botao>
                <x-botao variante="primario" tamanho="sm" @click="$store.ui.salvarPreferencias()">Salvar preferências</x-botao>
            </div>
        </div>
    </div>
</div>
