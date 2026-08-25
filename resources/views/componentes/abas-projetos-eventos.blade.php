@props(['ativa'])
<div class="flex gap-1 border-b border-linha mb-8">
    <a href="{{ route('projetos.index') }}" @if($ativa === 'projetos') aria-current="page" @endif class="px-5 py-3 font-util font-semibold text-sm border-b-2 -mb-px {{ $ativa === 'projetos' ? 'border-ouro text-azul-faixa' : 'border-transparent text-fumaca hover:text-azul-faixa' }}">Projetos</a>
    <a href="{{ route('eventos.index') }}" @if($ativa === 'eventos') aria-current="page" @endif class="px-5 py-3 font-util font-semibold text-sm border-b-2 -mb-px {{ $ativa === 'eventos' ? 'border-ouro text-azul-faixa' : 'border-transparent text-fumaca hover:text-azul-faixa' }}">Eventos</a>
</div>
