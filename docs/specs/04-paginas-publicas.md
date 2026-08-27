# 04 — Páginas Públicas

Convenções desta spec: cada seção lista **conteúdo → fonte de dados → comportamento**. Toda listagem tem estado vazio definido. Todo texto de botão é específico ("Doar agora", nunca "Continuar").

---

## 1. Componentes globais

### 1.1 Header

```
┌──────────────────────────────────────────────────────────────────────┐
│ [logo horizontal 168px]   Home  Sobre  Projetos e Eventos  Notícias │
│                            Contato        [ Doar agora ]  [☰ mobile] │
└──────────────────────────────────────────────────────────────────────┘
```

- Altura 88 px desktop / 68 px mobile. Sticky, `z-50`.
- Sobre o hero da home: fundo transparente, logo em versão branca, itens brancos.
- Após 80 px de scroll (ou em qualquer página que não seja a home): fundo `azul-faixa` com `backdrop-filter: blur(8px)` e `rgb(4 45 95 / .92)`.
- Logo: `docs/imgs/logo_horizontal-header.png` (1272×309) → exportar `logo-horizontal.webp` em 336×82 (2×) e uma variante `logo-horizontal-branca.webp` com o texto em branco para uso sobre o hero. `width`/`height` explícitos. Envolvida em `<a href="/" aria-label="Instituto Construindo Campeões — página inicial">`.
- "Doar agora": `<a>` com variante `primario` (fundo `ouro`, texto `azul-faixa`), ícone `fa-hand-holding-heart`.
- Mobile: drawer da direita, largura 320 px, foco preso, `Esc` fecha, `inert` no `<main>`, `overscroll-behavior: contain`, itens em Archivo 600 22 px, CTA no rodapé do drawer.

### 1.2 Footer

```
┌──────────── .faixa (14px navy inclinada) ────────────────────────────┐
│ [logo quadrada 120px]  │ NAVEGAÇÃO   │ CONTATO      │ APOIE         │
│ Oportunidades que      │ Home        │ Rua …        │ Chave PIX:    │
│ transformam vidas.     │ Sobre Nós   │ Goiânia/GO   │ pix@…  [copiar]│
│ [ig][fb][yt][in]       │ Projetos…   │ (62) …       │ [ Doar agora ]│
│                        │ Notícias    │ contato@…    │               │
│                        │ Contato     │ [WhatsApp]   │               │
│                        │ Privacidade │              │               │
├──────────────────────────────────────────────────────────────────────┤
│ © 2026 Instituto Construindo Campeões · CNPJ … · Todos os direitos … │
└──────────────────────────────────────────────────────────────────────┘
```
Fundo `azul-noite`. Títulos de coluna em eyebrow `ouro`. Ícones de rede com `aria-label` individual. Endereço em `<address>`. Telefone em `<a href="tel:">`, e-mail em `<a href="mailto:">`.

### 1.3 Botão flutuante do WhatsApp
Conforme spec 01 §7.

### 1.4 Aviso de cookies
Conforme spec 07 §1.

---

## 2. HOME — `/`

### 2.1 Hero com vídeo — o momento principal

```
┌───────────────────────────────────────────────────────────────────────┐
│                                                                       │
│   ── INSTITUTO CONSTRUINDO CAMPEÕES                    [vídeo         │
│                                                         golden hour,  │
│   OPORTUNIDADES QUE                                     bola em       │
│   TRANSFORMAM VIDAS                                     quadra,       │
│                                                         mãos unidas]  │
│   Esporte, educação e cidadania para crianças                         │
│   e jovens em todo o Estado de Goiás.                                 │
│                                                                       │
│   [ Doar agora ]   [ Conheça os projetos ]              [⏸]           │
│                                                                       │
│   ESPORTE ▍ EDUCAÇÃO ▍▍ CIDADANIA ▍▍▍ TRANSFORMAÇÃO ▍▍▍▍             │
└──────────────── .faixa ───────────────────────────────────────────────┘
```

- **Altura:** responsiva — mobile `min(78svh, 640px)`, mínimo 480 px; desktop (`md:`) `min(88svh, 820px)`, mínimo 560 px. Menor no mobile para não exigir um corte horizontal tão agressivo de um vídeo 16:9 numa tela estreita e alta. `svh` para não pular com a barra do navegador mobile.
- **Vídeo:** `docs/imgs/0827.mp4` reencodado (spec 06 §4). `<video autoplay muted loop playsinline preload="none" poster="…">`, `object-fit: cover`, `aria-hidden="true"`. Ken Burns `scale 1→1.06` em 20 s alternado.
- **Scrim:** `linear-gradient(105deg, rgb(2 26 56 / .90) 0%, rgb(2 26 56 / .72) 45%, rgb(2 26 56 / .35) 100%)`. Garante contraste ≥ 7:1 do texto branco em qualquer frame.
- **Carregamento condicional** (`hero-video.js`): o `<source>` só é injetado se — `matchMedia('(prefers-reduced-motion: no-preference)')` **e** `navigator.connection?.saveData !== true` **e** `effectiveType` não em `['slow-2g','2g','3g']`. Roda em qualquer largura de tela, inclusive mobile — a proteção contra lentidão é por tipo de conexão, não por tamanho de viewport. A injeção acontece em `requestIdleCallback` **depois** do evento `load`, para o vídeo nunca competir com o LCP. Fora dessas condições fica o poster.
- **LCP:** é o `<h1>`, não o vídeo. O poster é `AVIF` ≤ 40 KB com `fetchpriority="high"`.
- **Controle de pausa:** obrigatório (WCAG 2.2.2). Botão 40 px, canto inferior direito do hero, ícone `fa-pause`/`fa-play`, `aria-label` alternando, `aria-pressed`, estado em `localStorage`.
- **Conteúdo:** vem do banner ativo de menor `ordem` com `tipo=video`. Título, subtítulo e CTAs editáveis. Se não houver banner válido → fallback codificado com o slogan.
- **Régua de pilares:** os 4 pilares com graus de faixa (1–4 traços `ouro`), links de âncora para a seção de pilares. Em mobile vira scroll horizontal com `scroll-snap`.
- **Abertura orquestrada** conforme spec 01 §6.1.

### 2.2 Carrossel de banners
Quando existir mais de um banner ativo, o hero vira slide 1 de N.
- `embla-carousel`, autoplay 7 s, **pausa** em hover, foco e `prefers-reduced-motion`.
- Setas `<button>` com `aria-label`; pontos como `<button role="tab">`; região com `aria-roledescription="carrossel"` e `aria-live="off"`.
- Setas de teclado ←/→ navegam quando o carrossel tem foco.
- Slides `tipo=imagem` usam `<picture>` com AVIF/WebP e o mesmo scrim.

### 2.3 Chamada de doação (destaque)
Faixa full-bleed em `azul-faixa`, imediatamente abaixo do hero — o pedido de doação aparece antes de qualquer texto institucional, porque é o trabalho da página.

```
┌─ .faixa ouro ────────────────────────────────────────────────────────┐
│ ── APOIE                                                             │
│ R$ 50 mantêm uma criança no projeto por um mês.        [ Doar agora ] │
│ Chave PIX: pix@… [copiar]                             [ Como ajudar ]│
└──────────────────────────────────────────────────────────────────────┘
```
Fonte: `textos_institucionais.doe_intro` + `configuracoes.pix_chave`. Botão "copiar" com feedback `aria-live="polite"` → "Chave PIX copiada".

### 2.4 Resumo institucional
Layout assimétrico 7/5: à esquerda eyebrow + h2 + 2 parágrafos + link "Conheça nossa história →"; à direita a foto de **Educação** em 4:5 com a `.faixa` cruzando o canto inferior. Fonte: `textos_institucionais.home_resumo`.

### 2.5 Os 4 pilares
Quatro painéis de foto lado a lado (2×2 no tablet, 1 coluna no mobile), proporção 4:5, altura 480 px no desktop.

| Painel | Foto | Grau | Ícone |
|---|---|---|---|
| Esporte | `nguyendesigner` | ▍ | `fa-futbol` |
| Educação | `tobitnazar` | ▍▍ | `fa-graduation-cap` |
| Cidadania | `samuel-willian` | ▍▍▍ | `fa-users` |
| Transformação | `tosin-olowoleni` | ▍▍▍▍ | `fa-seedling` |

Cada painel: overlay navy, ícone `ouro` 28 px, graus, nome do pilar em display, e uma linha de descrição que aparece em hover/foco (`max-height` → não: usar `opacity`+`translateY` com altura já reservada, para não causar reflow). Todo o painel é um `<a href="/projetos?pilar=esporte">`. Fonte: `textos_institucionais.pilar_*`.

### 2.6 Projetos em destaque
`Projeto::destaque()->ordenado()->take(3)` com fallback para os 3 mais recentes. Grade de 3 cards. Card: capa 16:9, chip do pilar, título h3, resumo em 2 linhas (`line-clamp-2`), meta (local · nº beneficiados), link "Ver projeto →". Rodapé da seção: "Ver todos os projetos →".
**Vazio:** seção inteira não renderiza.

### 2.7 Números de impacto
Faixa `azul-faixa` full-bleed, 4 colunas. Por item: ícone `ouro`, valor em Archivo Expanded 800 `clamp(2.5rem, 5vw, 4rem)` com `tabular-nums`, rótulo em eyebrow branco. Contador animado (spec 01 §6.3). Fonte: `numeros_impacto`.
**Vazio:** seção não renderiza.

### 2.8 Últimas notícias
`Noticia::publicado()->latest('publicado_em')->take(3)`. Card: capa 3:2, chip da categoria, data (`IntlDateFormatter` → `12 de agosto de 2026`) com `<time datetime>`, título h3 `line-clamp-2`, resumo `line-clamp-2`. Link "Todas as notícias →".
**Vazio:** seção não renderiza.

### 2.9 Depoimento único
Um depoimento em destaque (o de menor `ordem`), grande, sobre fundo `giz` com glifo `fa-quote-left` em `ouro` 15% atrás do texto. Texto em Source Serif 4 `clamp(1.375rem, 2.2vw, 1.875rem)`, itálico real. Foto circular 64 px + nome + papel.

### 2.10 Pré-rodapé de conversão
Foto de **Transformação** em full-bleed com scrim, h2 "Faça parte desta construção", dois CTAs: "Doar agora" e "Falar no WhatsApp".

---

## 3. SOBRE NÓS — `/sobre-nos`

1. **Cabeçalho de página** — faixa `azul-faixa` 280 px, eyebrow `QUEM SOMOS`, h1 "Sobre o Instituto", breadcrumb.
2. **História** — layout 5/7 com a foto de Cidadania à esquerda em 4:5 e o texto à direita, medida 68ch. Fonte: `textos_institucionais.sobre_historia`. Marcador `no-faixa` ao fim do texto.
3. **Missão · Visão · Valores** — 3 cards em `branco` com borda `linha`, ícone em `ouro` (`fa-bullseye`… → usar `fa-trophy`, `fa-eye`, `fa-shield-halved`), h3 e corpo. Valores em lista com bullet `no-faixa`.
4. **Os 4 pilares** — reaproveita `cartao-pilar` da home, versão horizontal (linha por pilar: grau + ícone + nome + descrição completa).
5. **Depoimentos** — carrossel de `depoimentos` ativos, 3 visíveis no desktop / 1 no mobile. Setas + pontos acessíveis. Card: `fa-quote-left`, texto, foto 56 px, nome, papel, cidade.
6. **Diretoria** — `membros_equipe` `tipo=diretoria`, grade de 3. Card: foto 1:1 em preto e branco que ganha cor no hover (`filter: grayscale(1)` → `0`, 180 ms — exceção justificada à regra "só transform/opacity": é um `filter`, também acelerado por GPU e sem reflow), nome em display, cargo em eyebrow `verde-fundo`, links sociais.
7. **Equipe** — mesma grade, `tipo=equipe`, 4 colunas.
8. **Galeria de fotos** — `galerias` com `contexto=sobre`. Grade tipo mosaico (`grid-auto-rows` + spans variados), lightbox `glightbox` com legenda e navegação por teclado. Máximo 12 visíveis + botão "Ver mais fotos". `loading="lazy"` em tudo.
   **Vazio:** seção não renderiza.

---

## 4. NOTÍCIAS — `/noticias`

### 4.1 Listagem
```
┌ QUEM SOMOS → NOTÍCIAS ───────────────────────────────────────────────┐
│ h1 NOTÍCIAS                                                          │
│ [🔍 Buscar notícias…        ]  [Todas][Institucional][Esporte][…]    │
├──────────────────────────────────────────────────────────────────────┤
│ ┌────────────┐ ┌────────────┐ ┌────────────┐                         │
│ │  capa 3:2  │ │            │ │            │      grade 3×3          │
│ │ chip  data │ │            │ │            │                         │
│ │ título     │ │            │ │            │                         │
│ │ resumo     │ │            │ │            │                         │
│ └────────────┘ └────────────┘ └────────────┘                         │
│                    ‹ 1 2 3 … ›                                       │
└──────────────────────────────────────────────────────────────────────┘
```
- Busca: `<form method="GET">` com `<label class="sr-only">`, `type="search"`, `name="busca"`, placeholder `Buscar notícias…` (termina com `…`), `autocomplete="off"`, `spellcheck="false"`. Botão submit habilitado sempre. Não bloquear paste.
- Categorias: `<a>` reais com `aria-current`. Chip ativo em `verde-campo`.
- 9 por página, `paginate()->withQueryString()`. Paginação com `rel="prev"`/`rel="next"` no `<head>`.
- Primeiros 3 cards: `loading="eager"`; restantes `lazy`.
- **Vazio com filtro:** ícone `fa-magnifying-glass`, "Nenhuma notícia encontrada para *termo*.", botão "Limpar filtros".
- **Vazio sem filtro:** "Ainda não há notícias publicadas."

### 4.2 Notícia interna — `/noticias/{slug}`
```
┌ breadcrumb: Home › Notícias › Título ────────────────────────────────┐
│ chip categoria · 12 de agosto de 2026 · por Instituto …              │
│ h1 TÍTULO DA NOTÍCIA                                                 │
│ lead (resumo)                                                        │
│ ┌──────────────── capa 16:9 full-width ─────────────────┐            │
│ └───────────────────────────────────────────────────────┘            │
│  corpo do texto, 68ch, centrado                        [barra de     │
│  …                                                      compartilhar │
│  ▨ nó da faixa (fim do artigo)                          sticky]      │
│  Galeria (mosaico + lightbox)                                        │
│  ── LEIA TAMBÉM: 3 cards da mesma categoria                          │
└──────────────────────────────────────────────────────────────────────┘
```
- Capa com `fetchpriority="high"` — é o LCP desta página.
- Corpo: `.prose` customizada — h2/h3 em Archivo Expanded, parágrafos em Source Serif 4 68ch, blockquote com barra `ouro` de 3 px à esquerda, listas com bullet `verde-campo`, imagens internas full-bleed com legenda, links `verde-fundo` sublinhados.
- **Compartilhar** — WhatsApp, Facebook, X, LinkedIn e "Copiar link". Cada um `<a target="_blank" rel="noopener">` com `aria-label` descritivo; o copiar é `<button>` com retorno `aria-live`. Sticky à esquerda no desktop (≥1280 px), horizontal abaixo do título no mobile.
- Galeria: `imagens` da notícia, lightbox.
- Contador `visualizacoes` incrementado por `increment()` sem disparar `updated_at`, e ignorando requisições com `User-Agent` de bot.
- JSON-LD `NewsArticle` (spec 06 §2).
- 404 se `status != publicado` ou `publicado_em > now()`.

---

## 5. PROJETOS E EVENTOS

Um item de menu, duas URLs indexáveis, alternador de abas com `<a>` reais (spec 02 §1).

### 5.1 `/projetos`
- Cabeçalho + abas `[ Projetos ] [ Eventos ]`.
- Filtros: pilar (4 chips + "Todos") e status (`Ativos`/`Concluídos`/`Todos`). `<form method="GET">`, aplica no `change` via Alpine + `history.replaceState`; funciona sem JS pelo botão "Filtrar".
- Grade 3×3, 9 por página. Card conforme home §2.6, com badge de status.
- Contador de resultados: "6 projetos" (numeral, `tabular-nums`).
- **Vazio:** "Nenhum projeto neste filtro." + "Limpar filtros".

### 5.2 `/projetos/{slug}`
```
┌ breadcrumb ──────────────────────────────────────────────────────────┐
│ ┌── capa full-bleed 21:9 com scrim ────────────────────────┐         │
│ │  ▍▍ chip pilar   badge Ativo                            │         │
│ │  h1 NOME DO PROJETO                                     │         │
│ └─────────────────────────────────────────────────────────┘         │
│ ┌── corpo 8 col ──────────────┐ ┌── ficha 4 col sticky ──┐          │
│ │ lead + texto rico           │ │ Pilar        Esporte    │          │
│ │                             │ │ Local        Goiânia    │          │
│ │ Galeria (mosaico+lightbox)  │ │ Público      7–14 anos  │          │
│ │                             │ │ Beneficiados 320        │          │
│ │ Eventos deste projeto       │ │ Período      2024–atual │          │
│ │  (lista de `linha-evento`)  │ │ Parceiros    …          │          │
│ │                             │ │ [ Apoiar este projeto ] │          │
│ └─────────────────────────────┘ └────────────────────────┘          │
│ ── OUTROS PROJETOS: 3 cards do mesmo pilar                           │
└──────────────────────────────────────────────────────────────────────┘
```
Ficha técnica é `<dl>`. Linhas nulas não renderizam. "Apoiar este projeto" → `/doe`. Eventos vinculados via `projeto_id`. JSON-LD `Project`→ usar `Organization` + `WebPage`.

### 5.3 `/eventos`
Formato **lista**, não grade — agenda se lê melhor em linhas.
```
│ [ Projetos ] [ Eventos ]                                             │
│ [Próximos ▾] [Tipo: Todos ▾] [De: __/__/____] [Até: __/__/____]     │
├──────────────────────────────────────────────────────────────────────┤
│ ┌────┐                                                               │
│ │ 12 │ FESTIVAL DE JIU-JITSU INFANTIL          [Próximo]            │
│ │SET │ ▸ Ginásio Rio Vermelho · Goiânia/GO                          │
│ │2026│ ▸ 14h às 18h · Gratuito · Competição                         │
│ └────┘ resumo em uma linha…                    [Detalhes →]          │
├──────────────────────────────────────────────────────────────────────┤
```
- Bloco de data à esquerda: dia em display 32 px, mês em eyebrow, ano em micro. Fundo `azul-faixa` para próximos, `linha` para realizados.
- Badge `Próximo` (`ouro`) / `Realizado` (cinza), derivado da data.
- Agrupado por mês com cabeçalho sticky ("SETEMBRO DE 2026").
- Campos de data: `type="date"`, `inputmode`, com `min`/`max` coerentes. Validação: se `de > ate`, erro inline "A data inicial deve ser anterior à final."
- Default `quando=proximos`. Se não houver nenhum próximo, mostra automaticamente os realizados com um aviso: "Não há eventos programados no momento. Veja o que já realizamos."
- Botão "Adicionar à agenda" gera `.ics` no cliente (Blob) — **e também** um link direto para Google Calendar, porque download iniciado por script é bloqueado em alguns contextos.

### 5.4 `/eventos/{slug}`
Capa 21:9, h1, ficha (`<dl>`: data e hora com `<time datetime>`, local com link para o mapa, tipo, gratuidade, projeto vinculado), corpo, galeria, CTA "Inscreva-se" se `inscricao_url`. Mapa embutido do local quando houver endereço. JSON-LD `Event` com `eventStatus` e `eventAttendanceMode`. Se o evento já passou, faixa no topo: "Este evento já foi realizado." + link para próximos.

---

## 6. CONTATO — `/contato`

```
┌ h1 CONTATO ──────────────────────────────────────────────────────────┐
│ ┌── formulário 7 col ────────────┐ ┌── dados 5 col ────────────┐    │
│ │ Nome*        [___________]     │ │ ▸ Endereço                │    │
│ │ E-mail*      [___________]     │ │   Rua …, Goiânia/GO       │    │
│ │ Telefone     [___________]     │ │ ▸ Telefone  (62) …        │    │
│ │ Assunto*     [selecione  ▾]    │ │ ▸ E-mail    contato@…     │    │
│ │ Mensagem*    [           ]     │ │ ▸ Horário   Seg–Sex 8–18h │    │
│ │              [           ]     │ │ [ Falar no WhatsApp ]     │    │
│ │ ☐ Concordo com a Política…*    │ │                           │    │
│ │              [ Enviar mensagem]│ │                           │    │
│ └────────────────────────────────┘ └───────────────────────────┘    │
├──────────── mapa full-width 420px, lazy ─────────────────────────────┤
```

**Campos**

| Campo | Tipo | Validação | `autocomplete` |
|---|---|---|---|
| nome | text | obrigatório, 3–140 | `name` |
| email | email | obrigatório, RFC+DNS | `email` |
| telefone | tel | opcional, máscara `(00) 00000-0000` | `tel-national` |
| assunto | select | obrigatório | `off` |
| mensagem | textarea | obrigatório, 10–2000, contador | `off` |
| consentimento | checkbox | obrigatório | — |

Opções de assunto: `Quero doar · Quero ser parceiro · Quero inscrever uma criança · Imprensa · Trabalhe conosco · Outro assunto`.

**Regras de formulário**
- `<label for>` real em todos; checkbox e label num único alvo de clique, sem zona morta.
- `type` e `inputmode` corretos; `spellcheck="false"` no e-mail.
- Máscara de telefone permissiva e que **nunca bloqueia paste**.
- Erros inline abaixo do campo, `aria-describedby`, `aria-invalid="true"`, e foco movido para o primeiro campo com erro no submit.
- Botão permanece habilitado até a requisição começar; então mostra spinner e "Enviando…".
- Sucesso: painel verde no topo do formulário com `role="status"`, texto "Mensagem enviada. Responderemos em até 2 dias úteis." O formulário é limpo. Sem redirect (mantém o contexto).
- `beforeunload` avisa se houver texto digitado e o usuário tentar sair.
- Contador de caracteres da mensagem com `aria-live="polite"` disparando só a cada 50 caracteres.

**Ao enviar** (`ContatoController@store`)
1. Valida (`ContatoRequest`).
2. Anti-spam: honeypot + time-trap + `throttle:5,10` (spec 07 §3).
3. `Contato::create()` — registro no painel.
4. `Mail::to(Configuracao::valor('contato_email_formulario'))` — Mailable `MensagemDeContato` com `replyTo` do remetente, enfileirado em `queue` (driver `database`) para não travar a resposta HTTP.
5. Retorna com `session('sucesso')`.

Falha no envio do e-mail **não** perde a mensagem: o registro já está no banco e o painel exibe badge "E-mail não entregue" com botão "Reenviar".

**Mapa** — `<iframe>` do Google Maps com `loading="lazy"`, `title="Localização do Instituto Construindo Campeões"`, altura 420 px, `referrerpolicy="no-referrer-when-downgrade"`. Fica atrás de um **placeholder clicável** (imagem estática + botão "Carregar mapa") até o consentimento de cookies ser dado — o embed do Google seta cookies. Após o consentimento, carrega direto.

---

## 7. DOE — `/doe`

Sem gateway. PIX estático + dados bancários.

```
┌ h1 DOE ──────── faixa navy 320px ────────────────────────────────────┐
│ ── APOIE   Sua doação vira oportunidade.                             │
│ lead: 2 linhas                                                       │
├──────────────────────────────────────────────────────────────────────┤
│ ┌── PIX 6 col ─────────────┐ ┌── impacto 6 col ─────────────┐        │
│ │  ┌──────────┐            │ │ R$ 30  Material escolar      │        │
│ │  │ QR Code  │            │ │        de uma criança/mês    │        │
│ │  │  SVG     │            │ │ R$ 50  Um mês de projeto     │        │
│ │  └──────────┘            │ │ R$ 100 Kimono e faixa        │        │
│ │  Chave (e-mail)          │ │ R$ 250 Transporte de equipe  │        │
│ │  pix@instituto…          │ │        para competição       │        │
│ │  [ Copiar chave PIX ]    │ │ Outro valor — qualquer ajuda │        │
│ │  Beneficiário: …         │ │        conta.                │        │
│ └──────────────────────────┘ └──────────────────────────────┘        │
├──────────────────────────────────────────────────────────────────────┤
│ TRANSFERÊNCIA BANCÁRIA — <dl> banco/agência/conta/titular/CNPJ       │
│                          [ Copiar dados bancários ]                  │
├──────────────────────────────────────────────────────────────────────┤
│ PARA ONDE VAI SUA DOAÇÃO — 4 blocos com ícone + % + descrição        │
├──────────────────────────────────────────────────────────────────────┤
│ foto Transformação full-bleed + "Outras formas de ajudar"            │
│  ▸ Seja parceiro   ▸ Doe materiais   ▸ Divulgue    [ WhatsApp ]      │
└──────────────────────────────────────────────────────────────────────┘
```

**QR Code do PIX**
- Gerado **no servidor** com `endroid/qr-code` como **SVG inline** (nítido em qualquer DPI, sem requisição extra, ~2 KB).
- Payload BR Code EMV-QR estático montado por `App\Services\GeradorPix` a partir de `pix_chave`, `pix_tipo`, `pix_beneficiario`, `pix_cidade`. Campos: `00` payload format, `26` merchant account (GUI `br.gov.bcb.pix` + chave), `52` `0000`, `53` `986`, `58` `BR`, `59` beneficiário (≤25 chars, sem acento, caixa alta), `60` cidade (≤15), `62` txid `***`, `63` CRC16-CCITT.
- **Sem campo de valor** (`54`) — doação de valor livre.
- Cacheado (`Cache::rememberForever`) e invalidado quando qualquer configuração do grupo `pix` muda.
- Contorno: quadrado 220 px, moldura branca 16 px, borda `linha`, logo quadrada 40 px ao centro com fundo branco — **e nível de correção de erro `H`** para o logo não inviabilizar a leitura.
- `role="img"` com `aria-label="QR Code para doação via PIX"`, e a chave sempre disponível em texto ao lado (o QR nunca é o único caminho).

**Copiar**
- "Copiar chave PIX" e "Copiar dados bancários": `navigator.clipboard.writeText` com fallback em `<textarea>` + `document.execCommand` para navegadores antigos/HTTP.
- Feedback: o rótulo do botão muda para "Copiado" com ícone `fa-check` por 2,4 s, e um `<span aria-live="polite">` anuncia "Chave PIX copiada.".
- A chave também é um `<input readonly>` selecionável, para quem prefere copiar manualmente.

**Valores sugeridos** — cards estáticos com valor + o que ele custeia. **Não são botões de pagamento** (não há gateway); são informativos, `<li>` numa `<ul>`, sem cursor de clique. Fonte: `textos_institucionais.doe_impacto`, editável.

**Transparência** — bloco com `textos_institucionais.doe_transparencia` e nota: "O Instituto presta contas de todos os recursos recebidos. Solicite nossos relatórios em contato@…".

**Sem gateway, explicitamente**: nenhum script de terceiro, nenhum iframe de pagamento, nenhum campo de cartão. A página não coleta dado algum do doador.

---

## 8. Política de Privacidade — `/politica-de-privacidade`
Página de conteúdo simples: h1, sumário com âncoras (`scroll-margin-top: 96px`), corpo de `textos_institucionais.privacidade`, data de última atualização. `noindex` **não** — deve ser indexável. Conteúdo em spec 07 §2.

---

## 9. Regras que valem para todas as páginas

- Um único `<h1>` por página; hierarquia sem pular níveis.
- `<main id="conteudo">` único, alvo do skip-link.
- Toda listagem tem estado vazio; nenhuma renderiza container vazio.
- Todo texto que pode ser longo tem `line-clamp-*` ou `break-words`; todo filho de flex que trunca tem `min-w-0`.
- `overflow-x: hidden` no `<body>` **e** correção da causa real do overflow — tabelas e blocos largos rolam dentro do próprio `overflow-x: auto`.
- Datas por `IntlDateFormatter`, números por `NumberFormatter`, locale `pt_BR`.
- Foco visível em tudo: `focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ouro`. Nenhum `outline: none` sem substituto.
- `touch-action: manipulation` nos alvos de toque; alvo mínimo 44×44 px.
- Nenhuma ação destrutiva no site público.
