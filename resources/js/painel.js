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
//
// Os ícones da barra do EasyMDE são, por padrão, classes do Font Awesome
// (<i class="fa fa-bold">). Como não carregamos o Font Awesome
// (autoDownloadFontAwesome: false), esses <i> ficavam sem glifo e a barra
// aparecia vazia. Aqui definimos a barra manualmente usando a opção `icon`
// do EasyMDE, que aceita markup — então cada botão traz seu próprio SVG
// inline e não depende de nenhuma fonte de ícones.
const svg = (miolo) =>
    `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${miolo}</svg>`;

const icones = {
    negrito: svg('<path d="M6 4h8a4 4 0 0 1 0 8H6z"/><path d="M6 12h9a4 4 0 0 1 0 8H6z"/>'),
    italico: svg('<line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/>'),
    // O dígito (2 ou 3) já vem do ::after nativo do EasyMDE — o SVG traz só o "H".
    titulo: svg('<path d="M6 5v14M18 5v14M6 12h12"/>'),
    listaSimples: svg('<line x1="9" y1="6" x2="20" y2="6"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="18" x2="20" y2="18"/><circle cx="4.5" cy="6" r="1.4" fill="currentColor" stroke="none"/><circle cx="4.5" cy="12" r="1.4" fill="currentColor" stroke="none"/><circle cx="4.5" cy="18" r="1.4" fill="currentColor" stroke="none"/>'),
    listaNumerada: svg('<line x1="10" y1="6" x2="20" y2="6"/><line x1="10" y1="12" x2="20" y2="12"/><line x1="10" y1="18" x2="20" y2="18"/><text x="2" y="8" font-size="7" font-family="sans-serif" font-weight="700" fill="currentColor" stroke="none">1</text><text x="2" y="14.5" font-size="7" font-family="sans-serif" font-weight="700" fill="currentColor" stroke="none">2</text><text x="2" y="21" font-size="7" font-family="sans-serif" font-weight="700" fill="currentColor" stroke="none">3</text>'),
    link: svg('<path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.5 1.5"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.5-1.5"/>'),
    citacao: svg('<path d="M7 7H4a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v2a3 3 0 0 1-3 3"/><path d="M18 7h-3a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v2a3 3 0 0 1-3 3"/>'),
    imagem: svg('<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>'),
    visualizar: svg('<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/>'),
};

async function iniciarEditores() {
    const campos = document.querySelectorAll('[data-editor-markdown]');
    if (!campos.length) return;

    const { default: EasyMDE } = await import('easymde');
    await import('easymde/dist/easymde.min.css');
    await import('../css/painel-editor.css');

    const barra = [
        { name: 'bold', action: EasyMDE.toggleBold, icon: icones.negrito, title: 'Negrito' },
        { name: 'italic', action: EasyMDE.toggleItalic, icon: icones.italico, title: 'Itálico' },
        { name: 'heading-2', action: EasyMDE.toggleHeading2, icon: icones.titulo, title: 'Título médio' },
        { name: 'heading-3', action: EasyMDE.toggleHeading3, icon: icones.titulo, title: 'Título pequeno' },
        '|',
        { name: 'unordered-list', action: EasyMDE.toggleUnorderedList, icon: icones.listaSimples, title: 'Lista com marcadores' },
        { name: 'ordered-list', action: EasyMDE.toggleOrderedList, icon: icones.listaNumerada, title: 'Lista numerada' },
        { name: 'link', action: EasyMDE.drawLink, icon: icones.link, title: 'Inserir link' },
        { name: 'quote', action: EasyMDE.toggleBlockquote, icon: icones.citacao, title: 'Citação' },
        { name: 'image', action: EasyMDE.drawImage, icon: icones.imagem, title: 'Inserir imagem' },
        '|',
        { name: 'preview', action: EasyMDE.togglePreview, icon: icones.visualizar, title: 'Pré-visualizar', noDisable: true },
    ];

    campos.forEach((campo) => {
        new EasyMDE({
            element: campo,
            spellChecker: false,
            autoDownloadFontAwesome: false,
            status: false,
            toolbar: barra,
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
