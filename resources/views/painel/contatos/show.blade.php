@extends('layouts.painel')
@section('titulo', 'Mensagem de '.$contato->nome)
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Mensagem de {{ $contato->nome }}" :migalhas="['Contatos']" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white border border-linha rounded p-6 space-y-4">
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-fumaca">Nome</dt><dd class="font-semibold">{{ $contato->nome }}</dd></div>
                    <div><dt class="text-fumaca">E-mail</dt><dd class="font-semibold">{{ $contato->email }}</dd></div>
                    @if($contato->telefone)<div><dt class="text-fumaca">Telefone</dt><dd class="font-semibold">{{ $contato->telefone }}</dd></div>@endif
                    <div><dt class="text-fumaca">Assunto</dt><dd class="font-semibold">{{ $contato->assunto }}</dd></div>
                    <div><dt class="text-fumaca">Data</dt><dd class="font-semibold tabular-nums">{{ $contato->created_at->format('d/m/Y H:i') }}</dd></div>
                </dl>
                <div>
                    <p class="text-fumaca text-sm mb-1">Mensagem</p>
                    <blockquote class="border-l-4 border-ouro pl-4 text-sm" style="white-space: pre-wrap">{{ $contato->mensagem }}</blockquote>
                </div>
                <details class="text-xs text-fumaca">
                    <summary class="cursor-pointer">Dados técnicos</summary>
                    <p class="mt-2">IP: {{ $contato->ip }}</p>
                    <p>Navegador: {{ $contato->user_agent }}</p>
                    <p>Consentimento LGPD: {{ $contato->consentimento ? 'Sim' : 'Não' }}</p>
                </details>
            </div>

            <div class="bg-white border border-linha rounded p-6">
                <form method="POST" action="{{ route('painel.contatos.notas', $contato) }}">
                    @csrf @method('PATCH')
                    <x-painel.campo nome="notas_internas" rotulo="Notas internas" tipo="textarea" :valor="$contato->notas_internas" />
                    <x-botao tipo="submit" variante="secundario" tamanho="sm" class="mt-3">Salvar notas</x-botao>
                </form>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-3">
            <x-botao :href="'mailto:'.$contato->email.'?subject=Re: '.rawurlencode($contato->assunto)" variante="primario" class="w-full" icone="envelope">Responder por e-mail</x-botao>
            @if($contato->telefone)
                <x-botao :href="'https://wa.me/55'.preg_replace('/\D/', '', $contato->telefone)" variante="secundario" class="w-full" icone="whatsapp">Responder no WhatsApp</x-botao>
            @endif
            <form method="PATCH" action="{{ route('painel.contatos.respondido', $contato) }}">
                @csrf
                <button type="submit" class="w-full px-4 py-3 rounded border border-linha text-sm font-semibold hover:bg-giz">{{ $contato->respondido ? 'Marcar como pendente' : 'Marcar como respondida' }}</button>
            </form>
            <form method="PATCH" action="{{ route('painel.contatos.lido', $contato) }}">
                @csrf
                <button type="submit" class="w-full px-4 py-3 rounded border border-linha text-sm font-semibold hover:bg-giz">{{ $contato->lido ? 'Marcar como não lida' : 'Marcar como lida' }}</button>
            </form>
        </div>
    </div>
@endsection
