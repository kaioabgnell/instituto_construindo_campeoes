export function iniciarHeroVideo() {
    const video = document.getElementById('video-hero');
    if (!video) return;

    const conexao = navigator.connection;
    const podeCarregar =
        window.matchMedia('(prefers-reduced-motion: no-preference)').matches &&
        window.innerWidth >= 768 &&
        conexao?.saveData !== true &&
        !['slow-2g', '2g'].includes(conexao?.effectiveType);

    if (!podeCarregar) return;

    const injetar = () => {
        const webm = video.dataset.webm;
        const mp4 = video.dataset.mp4;

        if (webm) {
            const sourceWebm = document.createElement('source');
            sourceWebm.src = webm;
            sourceWebm.type = 'video/webm';
            video.appendChild(sourceWebm);
        }

        const sourceMp4 = document.createElement('source');
        sourceMp4.src = mp4;
        sourceMp4.type = 'video/mp4';
        video.appendChild(sourceMp4);

        video.preload = 'auto';
        video.load();

        const pausadoSalvo = localStorage.getItem('icc_video_pausado') === '1';
        if (!pausadoSalvo) {
            video.play().catch(() => {});
        } else {
            atualizarBotaoPausa(true);
        }
    };

    const rodar = () => {
        if ('requestIdleCallback' in window) {
            requestIdleCallback(injetar, { timeout: 2000 });
        } else {
            setTimeout(injetar, 200);
        }
    };

    if (document.readyState === 'complete') {
        rodar();
    } else {
        window.addEventListener('load', rodar);
    }

    const botaoPausa = document.getElementById('botao-pausar-video');
    if (botaoPausa) {
        botaoPausa.addEventListener('click', () => {
            const pausado = video.paused;
            if (pausado) {
                video.play().catch(() => {});
            } else {
                video.pause();
            }
            atualizarBotaoPausa(!pausado);
            localStorage.setItem('icc_video_pausado', !pausado ? '1' : '0');
        });
    }

    function atualizarBotaoPausa(pausado) {
        if (!botaoPausa) return;
        botaoPausa.setAttribute('aria-pressed', pausado.toString());
        botaoPausa.setAttribute('aria-label', pausado ? 'Reproduzir vídeo de fundo' : 'Pausar vídeo de fundo');
        botaoPausa.innerHTML = '';
        const icone = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        icone.setAttribute('class', 'w-4 h-4');
        icone.setAttribute('aria-hidden', 'true');
        const use = document.createElementNS('http://www.w3.org/2000/svg', 'use');
        use.setAttributeNS('http://www.w3.org/1999/xlink', 'href', `/icons/sprite.svg#${pausado ? 'play' : 'pause'}`);
        icone.appendChild(use);
        botaoPausa.appendChild(icone);
    }
}
