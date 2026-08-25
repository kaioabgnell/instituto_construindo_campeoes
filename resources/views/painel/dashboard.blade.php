@extends('layouts.painel')
@section('titulo', 'Dashboard')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Dashboard" />

    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
        <x-painel.cartao-metrica icone="newspaper" :valor="$noticiasPublicadas" rotulo="Notícias publicadas" :url="route('painel.noticias.index')" />
        <x-painel.cartao-metrica icone="diagram-project" :valor="$projetosAtivos" rotulo="Projetos ativos" :url="route('painel.projetos.index')" />
        <x-painel.cartao-metrica icone="calendar-days" :valor="$proximosEventosCount" rotulo="Próximos eventos" :url="route('painel.eventos.index')" />
        <x-painel.cartao-metrica icone="inbox" :valor="$mensagensNaoLidas" rotulo="Mensagens não lidas" :url="route('painel.contatos.index')" />
        <x-painel.cartao-metrica icone="images" :valor="$bannersAtivos" rotulo="Banners ativos" :url="route('painel.banners.index')" />
        <x-painel.cartao-metrica icone="users" :valor="$membrosEquipe" rotulo="Membros da equipe" :url="route('painel.equipe.index')" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-linha rounded p-5">
            <h2 class="text-base font-semibold mb-4">Últimas mensagens</h2>
            @forelse($ultimosContatos as $contato)
                <a href="{{ route('painel.contatos.show', $contato) }}" class="flex items-center justify-between py-2.5 border-b border-linha last:border-0 text-sm">
                    <span class="{{ !$contato->lido ? 'font-semibold' : '' }}">{{ $contato->nome }}</span>
                    <span class="text-fumaca text-xs">{{ $contato->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <p class="text-sm text-fumaca">Nenhuma mensagem recebida ainda.</p>
            @endforelse
        </div>
        <div class="bg-white border border-linha rounded p-5">
            <h2 class="text-base font-semibold mb-4">Próximos eventos</h2>
            @forelse($proximosEventos as $evento)
                <a href="{{ route('painel.eventos.edit', $evento) }}" class="flex items-center justify-between py-2.5 border-b border-linha last:border-0 text-sm">
                    <span>{{ $evento->titulo }}</span>
                    <span class="text-fumaca text-xs tabular-nums">{{ $evento->data_inicio->format('d/m/Y') }}</span>
                </a>
            @empty
                <p class="text-sm text-fumaca">Nenhum evento agendado.</p>
            @endforelse
        </div>
    </div>
@endsection
