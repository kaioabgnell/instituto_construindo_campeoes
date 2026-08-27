# 01 — Design System

## 1. Direção criativa

**Assunto concreto:** um instituto goiano que usa esporte de tatame e de quadra como porta de entrada para educação e cidadania de crianças em periferia.
**Público:** doadores pessoa física, empresas patrocinadoras, avaliadores de editais públicos de esporte e cultura, e as famílias atendidas.
**Trabalho da home:** convencer um desconhecido, em 8 segundos, de que o instituto é real, competente e digno de dinheiro — e levá-lo ao `/doe`.

### O elemento-assinatura: **a faixa**

A logo não tem um símbolo genérico: tem uma **faixa de artes marciais amarrada com nó**, sustentando três figuras de braços erguidos. É o artefato mais característico do universo do instituto e é o que a identidade do site vai explorar. A faixa aparece em três papéis, e só nesses três:

1. **Barra-faixa** — uma faixa navy de 14 px de altura com uma leve inclinação de −1,2° que atravessa a base do hero e separa blocos de seção. Não é uma linha decorativa: é o mesmo objeto da logo, reencontrado no layout.
2. **Graus da faixa** — os 4 pilares recebem 1, 2, 3 e 4 traços verticais (as "pontas" brancas costuradas na faixa). Isso codifica informação verdadeira: os pilares são uma progressão (o esporte é a porta de entrada, a transformação é o resultado), e grau de faixa é exatamente a linguagem de progresso desse mundo. Não usar numeração `01 / 02 / 03` — os graus substituem isso com significado.
3. **O nó** — um glifo SVG do nó da faixa (extraído da logo) usado como marcador de fim de artigo e como bullet das listas de valores. Um único glifo, usado com parcimônia.

Toda a ousadia do projeto está aqui. O resto — grid, cards, tabelas, formulários — é disciplinado e silencioso.

### O que este projeto deliberadamente NÃO é

Para não cair nos visuais que hoje denunciam geração automática, ficam vetados:
- fundo creme (`#F4F1EA`) com display serifado e acento terracota;
- fundo quase-preto com um único acento verde-ácido ou vermelhão;
- layout de jornal com fios capilares, raio zero e colunas densas;
- cards brancos flutuando com sombra difusa, gradiente roxo→azul, e "número grande + rótulo pequeno" como hero;
- ilustrações vetoriais de pessoas genéricas. Só fotografia real.

A base é **navy dominante + off-white frio + amarelo saturado**, imposta pela marca — não escolhida por default.

---

## 2. Cores

```css
/* resources/css/app.css — @theme do Tailwind v4 */
@theme {
  /* Marca */
  --color-azul-faixa:  #042D5F;  /* primária — headers, tipografia display, faixa */
  --color-azul-noite:  #021A38;  /* scrim do hero, rodapé */
  --color-azul-clara:  #0A4A93;  /* hover de superfícies navy */
  --color-verde-campo: #018239;  /* secundária — links, tags, sucesso */
  --color-verde-fundo: #016B2F;  /* verde acessível para texto sobre verde */
  --color-ouro:        #FEBC03;  /* acento — CTA de doação, graus da faixa */
  --color-ouro-escuro: #DDA300;  /* hover do acento */

  /* Neutros */
  --color-giz:      #F6F7F9;  /* fundo de página (frio, não creme) */
  --color-branco:   #FFFFFF;
  --color-grafite:  #16202E;  /* texto corrido */
  --color-fumaca:   #5A6675;  /* texto secundário, metadados */
  --color-linha:    #E3E7EC;  /* bordas, divisores, bordas de tabela */
  --color-erro:     #B3261E;
}
```

### Contraste verificado (WCAG 2.1)

| Combinação | Razão | Veredito |
|---|---|---|
| `#FEBC03` sobre `#042D5F` | 7,9:1 | AAA texto grande, AA normal ✅ |
| `#042D5F` sobre `#FEBC03` | 7,9:1 | ✅ — usar no botão "Doar agora" |
| `#FFFFFF` sobre `#042D5F` | 13,6:1 | AAA ✅ |
| `#FFFFFF` sobre `#018239` | 4,93:1 | AA apenas ≥16 px **ou** peso ≥600 ⚠️ |
| `#FFFFFF` sobre `#016B2F` | 6,67:1 | AA em qualquer tamanho ✅ |
| `#16202E` sobre `#F6F7F9` | 15,2:1 | AAA ✅ |
| `#5A6675` sobre `#F6F7F9` | 5,43:1 | AA ✅ |

**Regra dura:** texto branco pequeno (<16 px) nunca vai sobre `--color-verde-campo`. Nesse caso usar `--color-verde-fundo`.

### Uso semântico

| Papel | Cor |
|---|---|
| Fundo de página | `giz` |
| Fundo de cards / tabelas | `branco` |
| Header (topo, sobre o hero) | transparente → `azul-faixa` ao rolar |
| Rodapé | `azul-noite` |
| CTA primário ("Doar agora") | fundo `ouro`, texto `azul-faixa` |
| CTA secundário | borda `azul-faixa`, texto `azul-faixa`, hover fundo `azul-faixa`/texto branco |
| CTA em superfície escura | borda branca 1,5 px, texto branco |
| Links no corpo do texto | `verde-fundo`, sublinhado com `text-underline-offset: 3px` |
| Tag/chip de categoria | fundo `verde-campo`/10%, texto `verde-fundo` |
| Badge "Próximo" | fundo `ouro`, texto `azul-faixa` |
| Badge "Realizado" | fundo `linha`, texto `fumaca` |

Sem tema escuro. O site é claro; declarar `<meta name="theme-color" content="#042D5F">` e `color-scheme: light` no `<html>`.

---

## 3. Tipografia

A logo usa uma sans **larga, pesada e itálica** — vocabulário esportivo de pôster. O corpo do texto vai na direção oposta, com uma **serifada institucional**, porque o site precisa ser lido por avaliador de edital e por doador, não só sentido. Essa tensão *pôster esportivo × relatório de fundação* é a personalidade tipográfica do projeto e é o inverso do que quase toda ONG faz (tudo sans).

| Papel | Fonte | Pesos | Uso |
|---|---|---|---|
| Display | **Archivo Expanded** (variável, eixo `wdth` 125) | 700, 800 | Títulos, números de impacto, nomes de seção |
| Corpo | **Source Serif 4** (variável) | 400, 600 | Parágrafos, corpo de notícia, descrições |
| Utilitário | **Archivo** (largura normal) | 500, 600 | Eyebrows, rótulos, botões, breadcrumbs, tabelas, **todo o painel admin** |

Ambas em Google Fonts e **auto-hospedadas** como `woff2` com subset `latin` + `latin-ext` (precisa de `ç ã õ é ê á í ó ú`). Ver spec 06 §5.

### Escala fluida

```css
--passo-display-1: clamp(2.75rem, 6.2vw, 5.5rem);   /* line-height .94  tracking -.03em */
--passo-display-2: clamp(2.125rem, 4vw, 3.5rem);    /* 1.00  -.02em */
--passo-h2:        clamp(1.75rem, 2.6vw, 2.5rem);   /* 1.10  -.015em */
--passo-h3:        1.375rem;                        /* 1.25  -.01em */
--passo-h4:        1.125rem;                        /* 1.35 */
--passo-eyebrow:   0.75rem;                         /* 1.00  +.18em  UPPERCASE */
--passo-lead:      clamp(1.125rem, 1.4vw, 1.3125rem); /* 1.55 */
--passo-corpo:     1.0625rem;                       /* 1.70 */
--passo-pequeno:   0.875rem;                        /* 1.60 */
--passo-micro:     0.75rem;                         /* 1.50 */
```

### Regras tipográficas

- Display sempre **CAIXA ALTA** com `letter-spacing: -0.03em` e `text-wrap: balance`.
- Eyebrow: Archivo 600, 12 px, `+0.18em`, caixa alta, cor `ouro` sobre navy / `verde-fundo` sobre claro. Sempre precedido de um traço de 24 px na mesma cor.
- Medida de leitura do corpo: **68 caracteres** (`max-width: 68ch`).
- Números de impacto: Archivo Expanded 800 + `font-variant-numeric: tabular-nums`.
- Reticências `…`, nunca `...`. Aspas curvas `“ ”`. Espaço não-quebrável em `12&nbsp;mil`, `R$&nbsp;50`, `(62)&nbsp;…`, e em `Instituto&nbsp;Construindo&nbsp;Campeões` quando cair em fim de linha.
- `translate="no"` no nome do instituto e em "PIX".
- Zero itálico falso: usar o eixo real ou não usar.

---

## 4. Grid, espaço e forma

- Container: `max-width: 1280px`, padding lateral `clamp(1.25rem, 5vw, 4rem)`.
- Grid de 12 colunas, `gap: 1.5rem` (24 px). Mobile colapsa para 1 coluna, tablet para 6.
- Base de espaçamento **4 px**. Ritmo vertical entre seções: `clamp(4.5rem, 9vw, 10rem)`.
- **Raio: 4 px em tudo.** Cantos quase retos — atlético e institucional, não "app fofo". Único desvio: chips/tags são pílula (`999px`).
- Sombra: uma só, discreta — `0 1px 2px rgb(4 45 95 / .06), 0 8px 24px -12px rgb(4 45 95 / .12)`. Cards em repouso não têm sombra; ganham no hover.
- Bordas: 1 px `--color-linha`. Em superfície navy: `rgb(255 255 255 / .14)`.
- Breakpoints (Tailwind default): `sm 640 · md 768 · lg 1024 · xl 1280 · 2xl 1536`.
- `env(safe-area-inset-*)` no header fixo, no botão flutuante do WhatsApp e no banner de cookies.

### O componente `.faixa`

```css
.faixa {
  height: 14px;
  background: var(--color-azul-faixa);
  transform: rotate(-1.2deg) scaleX(1.06);
  transform-origin: left center;
}
.faixa--ouro { background: var(--color-ouro); }
.faixa--fina { height: 6px; }
```
Usada em: base do hero, topo do rodapé, divisor antes do bloco de doação, e sublinhado do título de seção ativo.

### Graus da faixa (`<x-grau :n="3" />`)

`n` traços verticais de 3×14 px, cor `ouro`, `gap: 4px`. Renderizado com `aria-hidden="true"` e acompanhado de texto real (`Pilar 3 de 4`) em `.sr-only`.

---

## 5. Componentes Blade

Cada item é um `resources/views/componentes/*.blade.php`. O markup e as classes Tailwind são portados de shadcn/ui (via MCP `shadcn`) e de blocos do 21st.dev (via MCP `magic`) — a estrutura e os estados vêm de lá; o comportamento é Alpine em vez de React.

### Globais
| Componente | Notas |
|---|---|
| `layouts/site` | `<head>` com SEO, preload de fontes, skip-link, `<main id="conteudo">` |
| `cabecalho` | Logo horizontal + nav + CTA "Doar agora". Transparente sobre o hero, vira `azul-faixa` com `backdrop-blur` após 80 px de scroll (Alpine + `@scroll.window.passive`). Sticky. |
| `menu-mobile` | Drawer lateral direito, `overscroll-behavior: contain`, foco preso, `Esc` fecha, `inert` no resto |
| `rodape` | 4 colunas: logo quadrada + slogan · navegação · contato · redes. `.faixa` no topo. |
| `botao-whatsapp` | Flutuante, canto inferior direito, `bottom: calc(1.5rem + env(safe-area-inset-bottom))`. Ver §7. |
| `aviso-cookies` | Barra inferior, 3 ações. Ver spec 07 §1. |
| `migalhas` | Breadcrumb + JSON-LD `BreadcrumbList` |
| `botao` | Variantes: `primario · secundario · fantasma · claro`. Tamanhos `sm · md · lg`. Sempre `<button>` para ação, `<a>` para navegação. |
| `eyebrow` | Traço + rótulo caixa alta |
| `titulo-secao` | Eyebrow + h2 + linha `.faixa--fina` opcional |
| `grau` | Graus da faixa |
| `no-faixa` | Glifo SVG do nó |
| `icone` | `<svg><use href="/icons/sprite.svg#{{ $nome }}"></use></svg>` + `aria-hidden` ou `<title>` |
| `imagem` | `<picture>` com AVIF/WebP/JPG, `srcset` 400/800/1200/1600, `width`/`height` obrigatórios, `loading`/`fetchpriority` por parâmetro |
| `revelar` | Wrapper que anima entrada por `IntersectionObserver` |

### De conteúdo
| Componente | Onde |
|---|---|
| `hero-video` | Home |
| `carrossel-banners` | Home |
| `cartao-pilar` | Home, Sobre |
| `contador-impacto` | Home |
| `cartao-noticia` | Home, Notícias |
| `cartao-projeto` | Home, Projetos |
| `linha-evento` | Eventos (formato lista, não card) |
| `cartao-membro` | Sobre |
| `carrossel-depoimentos` | Sobre, Home |
| `grade-galeria` | Sobre, Projetos, Notícias — abre `glightbox` |
| `campo-formulario` | Contato — label, input, erro inline, `aria-describedby` |
| `bloco-pix` | Doe — QR SVG + chave + botão copiar |
| `compartilhar` | Notícia interna — WhatsApp, Facebook, X, LinkedIn, copiar link |
| `paginacao` | Notícias, Projetos, Eventos, painel |
| `estado-vazio` | Ícone + frase + ação. Obrigatório em toda listagem. |

### Do painel
| Componente | Notas |
|---|---|
| `painel.tabela` | Ver spec 05 §4 |
| `painel.cabecalho-pagina` | Título + breadcrumb + botão "Novo" |
| `painel.campo` | Input/textarea/select/toggle/data com erro inline |
| `painel.editor` | Editor de texto rico. Ver spec 05 §5. |
| `painel.upload-imagem` | Dropzone, preview, crop de proporção, campo `alt` obrigatório |
| `painel.upload-galeria` | Múltiplo, ordenável por arrastar, legenda por item |
| `painel.confirmar-exclusao` | Modal. Exclusão nunca é imediata. |
| `painel.alerta` | Flash de sucesso/erro com `aria-live="polite"` |
| `painel.cartao-metrica` | Dashboard |

---

## 6. Movimento

Orçamento de movimento pequeno e proposital. Excesso de animação é justamente o que faz um site parecer gerado automaticamente.

```css
--dur-micro: 180ms;   /* hover, foco */
--dur-entra: 320ms;   /* reveal de seção */
--dur-hero:  760ms;   /* abertura do hero */
--ease-faixa: cubic-bezier(.16, 1, .3, 1);
```

**Regras invioláveis**
- Animar **somente** `transform` e `opacity`.
- **Nunca** `transition: all` — listar as propriedades.
- `transform-origin` explícito sempre.
- Toda animação é interrompível.

**Inventário completo de movimento (nada além disto):**

1. **Abertura do hero** (uma vez, no load) — momento orquestrado, 760 ms:
   `t=0` vídeo aparece de `opacity 0 → 1` e `scale 1.04 → 1`; `t=120ms` a `.faixa` desenha da esquerda para a direita (`scaleX 0 → 1`); `t=260ms` o título sobe 24 px com fade, palavra por palavra em 3 grupos de 60 ms; `t=520ms` subtítulo e botões sobem 16 px.
2. **Reveal ao rolar** — `translateY(20px) → 0` + fade, 320 ms, `threshold: 0.15`, dispara **uma vez** por elemento. Grupos com `stagger` de 70 ms, no máximo 4 itens.
3. **Contadores de impacto** — de 0 ao valor em 1200 ms com `easeOutExpo`, ao entrar na viewport. Em `prefers-reduced-motion` mostra o valor final direto.
4. **Hover de card** — `translateY(-3px)` + sombra em 180 ms. Foto interna `scale(1.03)` com `overflow: hidden`.
5. **Ken Burns do vídeo do hero** — `scale 1 → 1.06` em 20 s, `alternate`, infinito.
6. **Header ao rolar** — cor de fundo e `backdrop-filter` em 240 ms.

**`prefers-reduced-motion: reduce`** — obrigatório:
```css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: .01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: .01ms !important;
  }
}
```
Além disso, em JS: o vídeo do hero **não é carregado nem tocado** — fica o poster estático. Contadores mostram valor final. Carrossel não faz autoplay.

O vídeo do hero tem 10 s em loop (movimento decorativo >5 s junto a outro conteúdo). Por WCAG 2.2.2 isso exige controle: um **botão de pausa/play discreto** no canto inferior direito do hero, ícone `fa-pause`/`fa-play`, `aria-label="Pausar vídeo de fundo"`, com o estado guardado em `localStorage`.

---

## 7. Botão flutuante do WhatsApp

- Posição: `position: fixed; right: 1.5rem; bottom: calc(1.5rem + env(safe-area-inset-bottom)); z-index: 40`.
- Forma: círculo 56 px (mobile) / 60 px (desktop), fundo `#25D366`, ícone `fa-brands fa-whatsapp` branco 26 px.
- Sombra: `0 6px 20px -4px rgb(4 45 95 / .35)`.
- Ao rolar 400 px, expande para pílula com o rótulo "Fale com o Instituto" (Archivo 600, 14 px), animando `width`… **não**: animar `max-width` causa reflow. Solução: o rótulo já existe com `opacity: 0; transform: translateX(8px)` e a pílula usa `grid-template-columns` fixo — anima só `opacity`/`transform` do texto e o pai usa `transition: none` com duas classes de largura discretas. Aceitável porque ocorre uma vez.
- É um `<a href="https://wa.me/55DDDNUMERO?text=…" target="_blank" rel="noopener">` com `aria-label="Conversar com o Instituto no WhatsApp"`.
- Número e mensagem pré-preenchida vêm de `Configuracao` (`whatsapp_numero`, `whatsapp_mensagem`).
- Fica acima do banner de cookies quando ele está visível (`bottom` ganha `+ 88px` via classe do Alpine).
- Não aparece nas rotas `/painel/*`.

---

## 8. Ícones

Font Awesome 6 Free, **self-hosted como sprite SVG com subset**. O webfont completo (~400 KB) está proibido.

Processo (`npm run icons`): um script Node lê `@fortawesome/fontawesome-free/svgs/**`, seleciona apenas os ícones da lista abaixo e monta `public/icons/sprite.svg` com `<symbol id="…" viewBox="0 0 512 512">`. Resultado esperado: **≈9 KB**, cacheável para sempre.

**Inventário fechado de ícones** (adicionar um novo exige atualizar esta lista):

`solid`: arrow-right · arrow-left · chevron-down · chevron-right · bars · xmark · magnifying-glass · calendar-days · location-dot · clock · phone · envelope · paper-plane · copy · check · circle-check · circle-exclamation · triangle-exclamation · play · pause · quote-left · users · graduation-cap · futbol · hand-holding-heart · heart · seedling · shield-halved · trophy · image · images · newspaper · diagram-project · sliders · gear · right-from-bracket · pen-to-square · trash · plus · eye · eye-slash · download · filter · list-check · inbox · lock · qrcode · share-nodes · link

`brands`: whatsapp · instagram · facebook-f · youtube · linkedin-in · x-twitter

**Regras**: ícone decorativo → `aria-hidden="true"`; ícone que carrega significado → `<title>` dentro do SVG; botão só-ícone → `aria-label`. Tamanho por `width`/`height` explícitos, cor por `currentColor`. Nenhum ícone acima da dobra bloqueia o render (sprite tem `preload` como `image`).

---

## 9. Fotografia

Os 4 ativos em `docs/imgs/` mapeiam exatamente nos 4 pilares. Essa correspondência é a espinha visual da home e da página Sobre.

| Arquivo | Conteúdo | Pilar | Grau | Recorte |
|---|---|---|---|---|
| `pexels-nguyendesigner-36871480.jpg` (6240×4160) | Criança descalça conduzindo bola em campo de terra | **Esporte** | 1 | 4:5 no ponto da bola |
| `pexels-tobitnazar-3087286.jpg` (3456×5184) | Menina escrevendo em sala de aula, luz quente de janela | **Educação** | 2 | 4:5 no rosto |
| `pexels-samuel-willian-…jpg` (3322×4983) | Duas crianças rindo no trepa-trepa da praça | **Cidadania** | 3 | 4:5 nos dois rostos |
| `pexels-tosin-olowoleni-…jpg` (3000×4496) | Crianças correndo felizes na rua, luz aberta | **Transformação** | 4 | 4:5 no menino central |

**Tratamento uniforme** (para que fotos de bancos diferentes leiam como um só ensaio):
- Temperatura levemente quente; saturação −6%; contraste +4%.
- Overlay `linear-gradient(to top, rgb(2 26 56 / .78) 0%, rgb(2 26 56 / .12) 55%, transparent 100%)` — garante contraste do rótulo do pilar sobre qualquer foto.
- Nunca um pilar sem overlay: o texto branco em cima exige.
- `object-fit: cover` com `object-position` definido por pilar (a foto de educação é vertical e o rosto está no terço superior).

**Vídeo do hero** (`0827.mp4`, fonte 1920×1080 HEVC 24,3 s, reencodado para 1280×720 H.264+AAC, ~4 MB): cenas de um evento real do Instituto — luta de MMA em octógono lotado, roda de capoeira com crianças, público em geral. Áudio é removido no reencode (o vídeo é sempre `muted`). Carrega no mobile também (proteções de saveData/conexão lenta/prefers-reduced-motion continuam ativas). Ver spec 06 §4.

`alt` de toda imagem de conteúdo é campo obrigatório no painel — sem `alt` não salva. Imagem puramente decorativa recebe `alt=""`.
