@extends('layouts.site')

@section('conteudo')
    <x-faixa-pagina eyebrow="Como atuamos" titulo="Projetos e Eventos" :migalhas="[
        ['nome' => 'Home', 'url' => route('home')],
        ['nome' => 'Projetos e Eventos', 'url' => route('projetos.index')],
        ['nome' => 'Eventos'],
    ]" />

    <section class="sec py-16 md:py-20">
        <div class="max-w-wrap mx-auto px-5 md:px-8">
            <x-abas-projetos-eventos ativa="eventos" />

            <form method="GET" action="{{ route('eventos.index') }}" class="flex flex-wrap items-end gap-4 mb-10">
                <div>
                    <label for="quando" class="block text-xs font-util font-semibold text-fumaca mb-1">Quando</label>
                    <select id="quando" name="quando" class="rounded border border-linha px-3 py-2 text-sm font-util bg-white text-grafite" onchange="this.form.submit()">
                        <option value="proximos" @selected($quando==='proximos')>Próximos</option>
                        <option value="realizados" @selected($quando==='realizados')>Realizados</option>
                        <option value="todos" @selected($quando==='todos')>Todos</option>
                    </select>
                </div>
                <div>
                    <label for="tipo" class="block text-xs font-util font-semibold text-fumaca mb-1">Tipo</label>
                    <select id="tipo" name="tipo" class="rounded border border-linha px-3 py-2 text-sm font-util bg-white text-grafite" onchange="this.form.submit()">
                        <option value="">Todos</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->slug }}" @selected($tipoAtivo===$tipo->slug)>{{ $tipo->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="de" class="block text-xs font-util font-semibold text-fumaca mb-1">De</label>
                    <input type="date" id="de" name="de" value="{{ request('de') }}" class="rounded border border-linha px-3 py-2 text-sm font-util bg-white text-grafite">
                </div>
                <div>
                    <label for="ate" class="block text-xs font-util font-semibold text-fumaca mb-1">Até</label>
                    <input type="date" id="ate" name="ate" value="{{ request('ate') }}" class="rounded border border-linha px-3 py-2 text-sm font-util bg-white text-grafite">
                </div>
                <button type="submit" class="px-4 py-2 rounded border border-azul-faixa text-azul-faixa font-util font-semibold text-sm">Filtrar</button>
                @error('ate')<p class="text-xs text-erro w-full">{{ $message }}</p>@enderror
            </form>

            @if($avisoSemProximos)
                <p class="text-sm text-fumaca font-util mb-6">Não há eventos programados no momento. Veja o que já realizamos.</p>
            @endif

            @if($eventos->isEmpty())
                <x-estado-vazio icone="calendar-days" titulo="Nenhum evento neste filtro." acao-rotulo="Limpar filtros" :acao-url="route('eventos.index')" />
            @else
                <div class="divide-y divide-linha border-t border-b border-linha">
                    @foreach($eventos as $evento)
                        <x-linha-evento :evento="$evento" />
                    @endforeach
                </div>
                <x-paginacao :paginador="$eventos" />
            @endif
        </div>
    </section>
@endsection
