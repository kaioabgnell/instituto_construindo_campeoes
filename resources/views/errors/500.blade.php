@extends('layouts.site')

@section('conteudo')
    <section class="pt-[68px] lg:pt-[88px] min-h-[70vh] flex items-center py-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8 text-center space-y-6 max-w-xl">
            <p class="eyebrow justify-center">Erro 500</p>
            <h1>Algo deu errado</h1>
            <p class="text-lg text-fumaca">Algo deu errado do nosso lado. Tente novamente em alguns minutos.</p>
            <x-botao :href="route('home')" variante="primario">Voltar para a Home</x-botao>
        </div>
    </section>
@endsection
