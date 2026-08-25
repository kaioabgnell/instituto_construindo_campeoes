import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import intersect from '@alpinejs/intersect';
import focus from '@alpinejs/focus';

const CHAVE_CONSENTIMENTO = 'icc_consentimento';
const VERSAO_POLITICA = 1;

function lerConsentimento() {
    try {
        const bruto = localStorage.getItem(CHAVE_CONSENTIMENTO);
        if (!bruto) return null;
        const dados = JSON.parse(bruto);
        if (dados.versao !== VERSAO_POLITICA) return null;
        return dados;
    } catch {
        return null;
    }
}

function gravarConsentimento(analise) {
    const dados = { versao: VERSAO_POLITICA, analise, data: new Date().toISOString() };
    try {
        localStorage.setItem(CHAVE_CONSENTIMENTO, JSON.stringify(dados));
    } catch {}
    document.cookie = `icc_consentimento=${analise ? '1' : '0'}; path=/; max-age=${60 * 60 * 24 * 365}; SameSite=Lax`;

    if (analise) {
        carregarGoogleAnalytics();
    }
}

function carregarGoogleAnalytics() {
    const id = document.querySelector('meta[name="ga4-id"]')?.content;
    if (!id || window.__gaCarregado) return;
    window.__gaCarregado = true;

    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${id}`;
    document.head.appendChild(script);

    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', id, { anonymize_ip: true });
}

Alpine.store('ui', {
    cookiesVisivel: lerConsentimento() === null,
    analiseSelecionada: false,

    init() {
        const consentimento = lerConsentimento();
        if (consentimento?.analise) {
            carregarGoogleAnalytics();
        }
    },

    aceitarCookies() {
        gravarConsentimento(true);
        this.cookiesVisivel = false;
    },

    recusarCookies() {
        gravarConsentimento(false);
        this.cookiesVisivel = false;
    },

    salvarPreferencias() {
        gravarConsentimento(this.analiseSelecionada);
        this.cookiesVisivel = false;
    },
});

Alpine.plugin(collapse);
Alpine.plugin(intersect);
Alpine.plugin(focus);
window.Alpine = Alpine;
Alpine.start();

if (document.getElementById('video-hero')) {
    import('./hero-video.js').then(({ iniciarHeroVideo }) => iniciarHeroVideo());
}

// Revelar seções ao rolar (IntersectionObserver, sem leitura de layout em render)
const observador = new IntersectionObserver(
    (entradas) => {
        entradas.forEach((entrada) => {
            if (entrada.isIntersecting) {
                entrada.target.classList.add('revelado');
                observador.unobserve(entrada.target);
            }
        });
    },
    { threshold: 0.15 }
);

document.querySelectorAll('[data-revelar]').forEach((el) => observador.observe(el));

// Contadores de impacto
function animarContador(elemento) {
    const alvo = parseInt(elemento.dataset.valor, 10);
    const prefereReduzido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefereReduzido || Number.isNaN(alvo)) {
        elemento.textContent = alvo || elemento.textContent;
        return;
    }

    const duracao = 1200;
    const inicio = performance.now();

    function passo(agora) {
        const progresso = Math.min((agora - inicio) / duracao, 1);
        const facilitado = 1 - Math.pow(1 - progresso, 4);
        elemento.textContent = Math.round(alvo * facilitado).toLocaleString('pt-BR');

        if (progresso < 1) {
            requestAnimationFrame(passo);
        }
    }

    requestAnimationFrame(passo);
}

const observadorContador = new IntersectionObserver(
    (entradas) => {
        entradas.forEach((entrada) => {
            if (entrada.isIntersecting) {
                animarContador(entrada.target);
                observadorContador.unobserve(entrada.target);
            }
        });
    },
    { threshold: 0.4 }
);

document.querySelectorAll('[data-contador]').forEach((el) => observadorContador.observe(el));

// Copiar para a área de transferência (PIX, dados bancários)
document.addEventListener('click', async (evento) => {
    const botao = evento.target.closest('[data-copiar]');
    if (!botao) return;

    const texto = botao.dataset.copiar;
    const rotuloOriginal = botao.innerHTML;
    const anunciante = document.getElementById('anuncio-copia');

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
    if (anunciante) anunciante.textContent = botao.dataset.mensagemCopia || 'Copiado.';

    setTimeout(() => {
        botao.innerHTML = rotuloOriginal;
    }, 2400);
});
