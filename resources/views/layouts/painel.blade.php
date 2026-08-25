<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Painel') — Instituto Construindo Campeões</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    @vite(['resources/css/app.css', 'resources/js/painel.js'])
</head>
<body class="antialiased bg-giz font-util" x-data="{ menuAberto: false }">
    <div class="lg:hidden fixed top-0 inset-x-0 z-40 bg-azul-faixa h-14 flex items-center justify-between px-4">
        <button type="button" @click="menuAberto = true" aria-label="Abrir menu" :aria-expanded="menuAberto.toString()" class="w-10 h-10 flex items-center justify-center text-white"><x-icone nome="bars" classe="w-5 h-5" /></button>
        <span class="text-white text-sm font-semibold">Painel</span>
        <div class="w-10"></div>
    </div>

    <div class="flex min-h-screen">
        <aside
            :class="menuAberto ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed lg:sticky top-0 left-0 z-50 h-screen w-[260px] bg-azul-faixa flex flex-col transition-transform duration-200 shrink-0"
            @keydown.escape.window="menuAberto = false"
            x-trap.noscroll="menuAberto"
        >
            <div class="flex items-center justify-between px-5 h-16 shrink-0">
                <a href="{{ route('painel.dashboard') }}" class="flex items-center gap-2">
                    <img src="/estaticos/img/logo-quadrada.webp" alt="" width="32" height="32" class="w-8 h-8">
                    <span class="text-white font-semibold text-sm">Painel</span>
                </a>
                <button type="button" @click="menuAberto = false" aria-label="Fechar menu" class="lg:hidden text-white w-9 h-9 flex items-center justify-center"><x-icone nome="xmark" classe="w-5 h-5" /></button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                <div>
                    <a href="{{ route('painel.dashboard') }}" @if(request()->routeIs('painel.dashboard')) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded text-sm font-semibold {{ request()->routeIs('painel.dashboard') ? 'bg-white/10 text-ouro border-l-[3px] border-ouro -ml-[3px] pl-[15px]' : 'text-white/80 hover:bg-white/5' }}">
                        <x-icone nome="sliders" classe="w-4 h-4" /> Dashboard
                    </a>
                </div>

                @php
                    $grupos = [
                        'Conteúdo' => [
                            ['painel.banners.index', 'images', 'Banners'],
                            ['painel.noticias.index', 'newspaper', 'Notícias'],
                            ['painel.categorias.index', 'filter', 'Categorias'],
                            ['painel.projetos.index', 'diagram-project', 'Projetos'],
                            ['painel.eventos.index', 'calendar-days', 'Eventos'],
                            ['painel.galerias.index', 'image', 'Galerias'],
                        ],
                        'Institucional' => [
                            ['painel.textos.index', 'pen-to-square', 'Textos'],
                            ['painel.equipe.index', 'users', 'Equipe'],
                            ['painel.depoimentos.index', 'quote-left', 'Depoimentos'],
                            ['painel.numeros-impacto.index', 'trophy', 'Números'],
                        ],
                        'Gestão' => [
                            ['painel.contatos.index', 'inbox', 'Contatos'],
                            ['painel.configuracoes.index', 'gear', 'Configurações'],
                        ],
                    ];
                @endphp

                @foreach($grupos as $rotulo => $itens)
                    <div>
                        <p class="eyebrow text-white/40 px-3 mb-2 text-[10px]">{{ $rotulo }}</p>
                        <div class="space-y-1">
                            @foreach($itens as [$rota, $icone, $nome])
                                @php $ativo = request()->routeIs(str_replace('.index', '.*', $rota)); @endphp
                                <a href="{{ route($rota) }}" @if($ativo) aria-current="page" @endif class="flex items-center gap-3 px-3 py-2.5 rounded text-sm {{ $ativo ? 'bg-white/10 text-ouro font-semibold border-l-[3px] border-ouro -ml-[3px] pl-[15px]' : 'text-white/80 hover:bg-white/5' }}">
                                    <x-icone :nome="$icone" classe="w-4 h-4" /> {{ $nome }}
                                    @if($nome === 'Contatos' && ($naoLidos = \App\Models\Contato::naoLido()->count()) > 0)
                                        <span class="ml-auto bg-ouro text-azul-faixa text-[11px] font-bold rounded-full px-1.5 py-0.5 tabular-nums">{{ $naoLidos }}</span>
                                        <span class="sr-only">{{ $naoLidos }} mensagens não lidas</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="px-3 py-4 border-t border-white/10 space-y-1 shrink-0">
                <a href="{{ route('painel.conta') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-sm text-white/80 hover:bg-white/5"><x-icone nome="gear" classe="w-4 h-4" /> Minha conta</a>
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded text-sm text-white/80 hover:bg-white/5"><x-icone nome="arrow-right" classe="w-4 h-4" /> Ver o site</a>
                <form method="POST" action="{{ route('painel.logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded text-sm text-white/80 hover:bg-white/5"><x-icone nome="right-from-bracket" classe="w-4 h-4" /> Sair</button>
                </form>
            </div>
        </aside>

        <div x-show="menuAberto" @click="menuAberto = false" class="lg:hidden fixed inset-0 bg-black/40 z-40" x-cloak></div>

        <main class="flex-1 min-w-0 pt-14 lg:pt-0">
            <div class="p-5 md:p-8 max-w-[1400px] mx-auto space-y-6">
                @if(auth()->user()->usaSenhaPadrao())
                    <div class="p-4 rounded bg-ouro/15 border border-ouro/40 text-azul-faixa text-sm font-semibold flex items-center gap-2">
                        <x-icone nome="triangle-exclamation" classe="w-4 h-4 shrink-0" />
                        Você ainda está usando a senha padrão.
                        <a href="{{ route('painel.conta') }}" class="underline underline-offset-2">Troque agora</a>
                    </div>
                @endif

                @if(session('sucesso'))
                    <div role="status" aria-live="polite" class="p-4 rounded bg-verde-campo/10 border border-verde-campo/30 text-verde-fundo text-sm font-semibold flex items-center gap-2">
                        <x-icone nome="circle-check" classe="w-4 h-4 shrink-0" /> {{ session('sucesso') }}
                    </div>
                @endif

                @if(session('erro'))
                    <div role="alert" class="p-4 rounded bg-erro/10 border border-erro/30 text-erro text-sm font-semibold flex items-center gap-2">
                        <x-icone nome="triangle-exclamation" classe="w-4 h-4 shrink-0" /> {{ session('erro') }}
                    </div>
                @endif

                @yield('conteudo')
            </div>
        </main>
    </div>

    <x-painel.confirmar-exclusao />
</body>
</html>
