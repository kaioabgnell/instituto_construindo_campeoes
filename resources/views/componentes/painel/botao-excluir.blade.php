@props(['url', 'titulo', 'descricao', 'alvo' => null])
<button
    type="button"
    @click="$store.exclusao.abrir('{{ addslashes($titulo) }}', '{{ addslashes($descricao) }}', '{{ $url }}')"
    aria-label="Excluir {{ $alvo ?? $titulo }}"
    class="w-9 h-9 inline-flex items-center justify-center rounded text-fumaca hover:text-erro hover:bg-erro/10"
>
    <x-icone nome="trash" classe="w-4 h-4" />
</button>
