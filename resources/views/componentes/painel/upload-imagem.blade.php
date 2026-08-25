@props(['nome' => 'imagem', 'altNome' => 'imagem_alt', 'atual' => null, 'altAtual' => null, 'rotulo' => 'Imagem', 'obrigatorio' => false, 'proporcao' => null])
<div x-data="{ preview: {{ $atual ? "'/midia/{$atual}'" : 'null' }} }">
    <p class="block text-sm font-semibold text-grafite mb-1.5">{{ $rotulo }} @if($obrigatorio) <span class="text-erro" aria-hidden="true"> *</span> @endif</p>

    <div class="border-2 border-dashed border-linha rounded p-4 text-center" :class="preview ? 'border-solid p-2' : ''">
        <template x-if="preview">
            <img :src="preview" alt="" class="w-full rounded max-h-48 object-cover mx-auto">
        </template>
        <template x-if="!preview">
            <div class="py-6 space-y-2 text-fumaca">
                <x-icone nome="image" classe="w-8 h-8 mx-auto" />
                <p class="text-xs">@if($proporcao) A imagem será recortada para {{ $proporcao }}. @endif</p>
            </div>
        </template>
        <label class="mt-2 inline-block text-xs font-semibold text-verde-fundo cursor-pointer">
            <span>{{ $atual ? 'Trocar imagem' : 'Selecionar imagem' }}</span>
            <input type="file" name="{{ $nome }}" accept="image/jpeg,image/png,image/webp,image/avif" class="sr-only"
                @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview">
        </label>
    </div>
    @error($nome)<p class="text-xs text-erro mt-1">{{ $message }}</p>@enderror

    <div class="mt-3">
        <label for="campo-{{ $altNome }}" class="block text-xs font-semibold text-grafite mb-1">Texto alternativo @if($obrigatorio) <span class="text-erro" aria-hidden="true"> *</span> @endif</label>
        <input type="text" id="campo-{{ $altNome }}" name="{{ $altNome }}" value="{{ old($altNome, $altAtual) }}" maxlength="180" class="w-full px-3 py-2 rounded border border-linha text-sm {{ $errors->has($altNome) ? '!border-erro' : '' }}" placeholder="Descreva a imagem para quem não pode vê-la.">
        @error($altNome)<p class="text-xs text-erro mt-1">{{ $message }}</p>@enderror
    </div>
</div>
