@extends('layouts.site')

@section('conteudo')
    <x-faixa-pagina eyebrow="Transparência" titulo="Política de Privacidade" :migalhas="[
        ['nome' => 'Home', 'url' => route('home')],
        ['nome' => 'Política de Privacidade'],
    ]" />

    <section class="sec py-16 md:py-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <div class="prosa mx-auto">
                {!! $texto?->corpo !!}
            </div>
        </div>
    </section>
@endsection
