import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';

Alpine.plugin(collapse);
Alpine.plugin(focus);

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

// Reordenar imagens de galeria (setas ↑ ↓)
document.addEventListener('click', async (evento) => {
    const botao = evento.target.closest('[data-mover-imagem]');
    if (!botao || botao.disabled) return;

    const container = botao.closest('.grid');
    const cartao = botao.closest('.group');
    const direcao = botao.dataset.moverImagem;
    const vizinho = direcao === 'cima' ? cartao.previousElementSibling : cartao.nextElementSibling;
    if (!vizinho) return;

    if (direcao === 'cima') {
        container.insertBefore(cartao, vizinho);
    } else {
        container.insertBefore(vizinho, cartao);
    }

    const ids = Array.from(container.querySelectorAll('[data-imagem-id]'))
        .filter((el, indice, arr) => arr.findIndex((e) => e.dataset.imagemId === el.dataset.imagemId) === indice)
        .map((el) => el.dataset.imagemId);

    await fetch(document.querySelector('form[id^="form-reordenar-"]')?.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            Accept: 'application/json',
        },
        body: JSON.stringify({ ids }),
    });
});

// Copiar (usado em Configurações/Doe — pré-visualização de PIX)
document.addEventListener('click', async (evento) => {
    const botao = evento.target.closest('[data-copiar]');
    if (!botao) return;

    const texto = botao.dataset.copiar;
    const rotuloOriginal = botao.innerHTML;

    try {
        await navigator.clipboard.writeText(texto);
    } catch {
        const area = document.createElement('textarea');
        area.value = texto;
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        document.execCommand('copy');
        document.body.removeChild(area);
    }

    botao.dataset.copiadoRotulo && (botao.innerHTML = botao.dataset.copiadoRotulo);
    setTimeout(() => { botao.innerHTML = rotuloOriginal; }, 2400);
});
