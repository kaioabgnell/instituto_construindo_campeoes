import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();

// Editor de Markdown — carregado só nas telas com [data-editor-markdown]
async function iniciarEditores() {
    const campos = document.querySelectorAll('[data-editor-markdown]');
    if (!campos.length) return;

    const { default: EasyMDE } = await import('easymde');
    await import('easymde/dist/easymde.min.css');

    campos.forEach((campo) => {
        new EasyMDE({
            element: campo,
            spellChecker: false,
            autoDownloadFontAwesome: false,
            status: false,
            toolbar: ['bold', 'italic', 'heading-2', 'heading-3', '|', 'unordered-list', 'ordered-list', 'link', 'quote', 'image', '|', 'preview'],
            placeholder: 'Escreva o conteúdo…',
        });
    });
}

iniciarEditores();

// Confirmação de exclusão — modal reutilizável via Alpine store
document.addEventListener('alpine:init', () => {
    Alpine.store('exclusao', {
        aberto: false,
        titulo: '',
        descricao: '',
        acaoUrl: '',

        abrir(titulo, descricao, acaoUrl) {
            this.titulo = titulo;
            this.descricao = descricao;
            this.acaoUrl = acaoUrl;
            this.aberto = true;
        },

        fechar() {
            this.aberto = false;
        },
    });
});

// Toggle de ativo/destaque via fetch com CSRF
document.addEventListener('click', async (evento) => {
    const botao = evento.target.closest('[data-alternar-url]');
    if (!botao) return;

    const estadoAnterior = botao.getAttribute('aria-pressed') === 'true';
    botao.setAttribute('aria-pressed', (!estadoAnterior).toString());
    botao.classList.toggle('bg-verde-campo', !estadoAnterior);
    botao.classList.toggle('bg-linha', estadoAnterior);

    try {
        const resposta = await fetch(botao.dataset.alternarUrl, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                Accept: 'application/json',
            },
        });

        if (!resposta.ok) throw new Error('Falha ao atualizar');
    } catch {
        botao.setAttribute('aria-pressed', estadoAnterior.toString());
        botao.classList.toggle('bg-verde-campo', estadoAnterior);
        botao.classList.toggle('bg-linha', !estadoAnterior);
    }
});
