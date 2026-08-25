<div
    x-data
    x-show="$store.exclusao.aberto"
    x-cloak
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-5"
    role="dialog"
    aria-modal="true"
    aria-labelledby="titulo-exclusao"
    @keydown.escape.window="$store.exclusao.fechar()"
>
    <div class="absolute inset-0 bg-azul-noite/60" @click="$store.exclusao.fechar()"></div>
    <div class="relative bg-white rounded max-w-sm w-full p-6 space-y-4" x-trap.noscroll="$store.exclusao.aberto">
        <h2 id="titulo-exclusao" class="text-lg" x-text="$store.exclusao.titulo"></h2>
        <p class="text-sm text-fumaca" x-text="$store.exclusao.descricao"></p>
        <div class="flex justify-end gap-3 pt-2">
            <button type="button" @click="$store.exclusao.fechar()" class="px-4 py-2 rounded border border-linha text-grafite font-semibold text-sm">Cancelar</button>
            <form method="POST" :action="$store.exclusao.acaoUrl">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded bg-erro text-white font-semibold text-sm">Excluir</button>
            </form>
        </div>
    </div>
</div>
