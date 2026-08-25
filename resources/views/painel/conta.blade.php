@extends('layouts.painel')
@section('titulo', 'Minha Conta')
@section('conteudo')
    <x-painel.cabecalho-pagina titulo="Minha Conta" />

    <div class="bg-white border border-linha rounded p-6 max-w-lg space-y-5">
        <div>
            <p class="text-sm text-fumaca">Usuário</p>
            <p class="font-semibold">{{ auth()->user()->name }} &middot; {{ auth()->user()->email }}</p>
        </div>

        <form method="POST" action="{{ route('painel.conta.senha') }}" class="space-y-4 pt-4 border-t border-linha">
            @csrf @method('PUT')
            <h2 class="text-base font-semibold">Trocar senha</h2>
            <x-painel.campo nome="senha_atual" rotulo="Senha atual" tipo="password" obrigatorio autocomplete="current-password" />
            <x-painel.campo nome="senha" rotulo="Nova senha" tipo="password" obrigatorio autocomplete="new-password" ajuda="Mínimo de 12 caracteres." />
            <x-painel.campo nome="senha_confirmation" rotulo="Confirmar nova senha" tipo="password" obrigatorio autocomplete="new-password" />
            <x-botao tipo="submit" variante="primario">Salvar nova senha</x-botao>
        </form>
    </div>
@endsection
