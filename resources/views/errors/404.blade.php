@extends('layouts.site')

@section('conteudo')
    <section class="pt-[68px] lg:pt-[88px] min-h-[70vh] flex items-center py-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8 text-center space-y-6 max-w-2xl">
            <p class="eyebrow justify-center">Erro 404</p>
            <h1>Página não encontrada</h1>
            <p class="text-lg text-fumaca">Não encontramos esta página. Ela pode ter sido movida ou removida.</p>

            <form method="GET" action="{{ route('noticias.index') }}" class="max-w-md mx-auto flex gap-2 pt-2">
                <label for="busca-404" class="sr-only">Buscar notícias…</label>
                <input type="search" id="busca-404" name="busca" placeholder="Buscar notícias…" autocomplete="off" spellcheck="false" class="flex-1 px-4 py-3 rounded border border-linha focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro">
                <x-botao tipo="submit" variante="secundario" icone="magnifying-glass">Buscar</x-botao>
            </form>

            <div class="flex flex-wrap justify-center gap-3 pt-4">
                <x-botao :href="route('home')" variante="primario">Home</x-botao>
                <x-botao :href="route('projetos.index')" variante="secundario">Projetos</x-botao>
                <x-botao :href="route('noticias.index')" variante="secundario">Notícias</x-botao>
                <x-botao :href="route('doe')" variante="secundario">Doe</x-botao>
            </div>
        </div>
    </section>
@endsection
