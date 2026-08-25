<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Entrar no Painel — Instituto Construindo Campeões</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    @vite(['resources/css/app.css', 'resources/js/painel.js'])
</head>
<body class="bg-azul-faixa min-h-screen flex items-center justify-center px-5 antialiased">
    <div class="w-full max-w-[420px]">
        <div class="faixa faixa--ouro mb-0"></div>
        <div class="bg-white rounded-b p-8 space-y-6">
            <div class="text-center space-y-3">
                <img src="/estaticos/img/logo-quadrada.webp" alt="" width="96" height="64" class="h-16 w-auto mx-auto">
                <p class="eyebrow justify-center">Painel Administrativo</p>
            </div>

            @if($errors->any())
                <div role="alert" class="p-3 rounded bg-erro/10 border border-erro/30 text-erro text-sm font-util flex items-center gap-2">
                    <x-icone nome="triangle-exclamation" classe="w-4 h-4 shrink-0" />
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('painel.login.autenticar') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-util font-semibold mb-1.5">E-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" spellcheck="false" autofocus class="w-full px-4 py-3 rounded border border-linha focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro">
                </div>
                <div>
                    <label for="password" class="block text-sm font-util font-semibold mb-1.5">Senha</label>
                    <div x-data="{ visivel: false }" class="relative">
                        <input :type="visivel ? 'text' : 'password'" id="password" name="password" required autocomplete="current-password" class="w-full px-4 py-3 pr-11 rounded border border-linha focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro">
                        <button type="button" @click="visivel = !visivel" :aria-label="visivel ? 'Ocultar senha' : 'Mostrar senha'" :aria-pressed="visivel.toString()" class="absolute right-3 top-1/2 -translate-y-1/2 text-fumaca">
                            <x-icone nome="eye" classe="w-4 h-4" />
                        </button>
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-fumaca">
                    <input type="checkbox" name="lembrar" class="w-4 h-4 accent-verde-campo"> Manter conectado
                </label>
                <x-botao tipo="submit" variante="primario" class="w-full">Entrar no painel</x-botao>
            </form>

            <a href="{{ route('home') }}" class="block text-center text-sm text-fumaca hover:text-verde-fundo">&larr; Voltar ao site</a>
        </div>
    </div>
</body>
</html>
