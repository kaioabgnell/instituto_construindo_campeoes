@props(['nome', 'rotulo', 'tipo' => 'text', 'obrigatorio' => false, 'valor' => null, 'ajuda' => null, 'opcoes' => null])
<div>
    <label for="campo-{{ $nome }}" class="block text-sm font-semibold text-grafite mb-1.5">
        {{ $rotulo }} @if($obrigatorio) <span aria-hidden="true" class="text-erro"> *</span><span class="sr-only"> (obrigatório)</span> @endif
    </label>

    @if($tipo === 'textarea')
        <textarea id="campo-{{ $nome }}" name="{{ $nome }}" rows="4" {{ $obrigatorio ? 'required' : '' }} {{ $attributes->merge(['class' => 'w-full px-3.5 py-2.5 rounded border border-linha bg-white text-grafite focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro text-sm '.($errors->has($nome) ? '!border-erro' : '')]) }}>{{ old($nome, $valor) }}</textarea>
    @elseif($tipo === 'select')
        <select id="campo-{{ $nome }}" name="{{ $nome }}" {{ $obrigatorio ? 'required' : '' }} {{ $attributes->merge(['class' => 'w-full px-3.5 py-2.5 rounded border border-linha bg-white text-grafite focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro text-sm '.($errors->has($nome) ? '!border-erro' : '')]) }}>
            @foreach($opcoes ?? [] as $chave => $rotuloOpcao)
                <option value="{{ $chave }}" @selected(old($nome, $valor) == $chave)>{{ $rotuloOpcao }}</option>
            @endforeach
        </select>
    @elseif($tipo === 'checkbox')
        <label class="flex items-center gap-2 text-sm text-grafite">
            <input type="checkbox" id="campo-{{ $nome }}" name="{{ $nome }}" value="1" @checked(old($nome, $valor)) class="w-5 h-5 accent-verde-campo">
            {{ $ajuda }}
        </label>
    @else
        <input type="{{ $tipo }}" id="campo-{{ $nome }}" name="{{ $nome }}" value="{{ old($nome, $valor) }}" {{ $obrigatorio ? 'required' : '' }} {{ $attributes->merge(['class' => 'w-full px-3.5 py-2.5 rounded border border-linha bg-white text-grafite focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro text-sm '.($errors->has($nome) ? '!border-erro' : '')]) }}>
    @endif

    @if($ajuda && $tipo !== 'checkbox' && !$errors->has($nome))
        <p class="text-xs text-fumaca mt-1">{{ $ajuda }}</p>
    @endif
    @error($nome)<p class="text-xs text-erro mt-1">{{ $message }}</p>@enderror
</div>
