@props(['nome', 'rotulo', 'tipo' => 'text', 'obrigatorio' => false, 'valor' => null, 'ajuda' => null])
<div>
    <label for="campo-{{ $nome }}" class="block text-sm font-util font-semibold text-grafite mb-1.5">
        {{ $rotulo }} @if($obrigatorio) <span aria-hidden="true" class="text-erro"> *</span><span class="sr-only"> (obrigatório)</span> @endif
    </label>
    @if($tipo === 'textarea')
        <textarea id="campo-{{ $nome }}" name="{{ $nome }}" rows="5" {{ $obrigatorio ? 'required' : '' }} {{ $attributes->merge(['class' => 'w-full px-4 py-3 rounded border border-linha focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro font-body '.($errors->has($nome) ? '!border-erro' : '')]) }} aria-describedby="{{ $errors->has($nome) ? 'erro-'.$nome : '' }}" aria-invalid="{{ $errors->has($nome) ? 'true' : 'false' }}">{{ old($nome, $valor) }}</textarea>
    @else
        <input type="{{ $tipo }}" id="campo-{{ $nome }}" name="{{ $nome }}" value="{{ old($nome, $valor) }}" {{ $obrigatorio ? 'required' : '' }} {{ $attributes->merge(['class' => 'w-full px-4 py-3 rounded border border-linha focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro font-body '.($errors->has($nome) ? '!border-erro' : '')]) }} aria-describedby="{{ $errors->has($nome) ? 'erro-'.$nome : '' }}" aria-invalid="{{ $errors->has($nome) ? 'true' : 'false' }}">
    @endif
    @if($ajuda && !$errors->has($nome))
        <p class="text-xs text-fumaca mt-1">{{ $ajuda }}</p>
    @endif
    @error($nome)
        <p id="erro-{{ $nome }}" class="text-xs text-erro mt-1 flex items-center gap-1"><x-icone nome="triangle-exclamation" classe="w-3 h-3" /> {{ $message }}</p>
    @enderror
</div>
