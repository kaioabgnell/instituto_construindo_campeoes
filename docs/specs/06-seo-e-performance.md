# 06 — SEO e Performance

## 1. SEO on-page

### Padrão de títulos

| Página | `<title>` |
|---|---|
| Home | `Instituto Construindo Campeões — Oportunidades que transformam vidas` |
| Sobre | `Sobre o Instituto — Instituto Construindo Campeões` |
| Notícias | `Notícias — Instituto Construindo Campeões` |
| Notícia | `{meta_titulo ?? titulo} — Instituto Construindo Campeões` |
| Projetos | `Projetos — Instituto Construindo Campeões` |
| Projeto | `{titulo} — Projetos — Instituto Construindo Campeões` |
| Eventos | `Agenda de Eventos — Instituto Construindo Campeões` |
| Evento | `{titulo} — {data} — Instituto Construindo Campeões` |
| Contato | `Contato — Instituto Construindo Campeões` |
| Doe | `Doe — Ajude a transformar vidas — Instituto Construindo Campeões` |

Limite 60 caracteres antes do sufixo; o painel avisa quando passa.
Listagens paginadas: página 2+ recebe ` — Página 2` no título e `noindex` **não** (paginação deve ser rastreável), mas com `rel="prev"`/`rel="next"`.

### Meta e canonical

Em todas as páginas, via `App\Services\Seo` e um `@stack('seo')`:

```html
<title>…</title>
<meta name="description" content="… ≤160 …">
<link rel="canonical" href="https://institutoconstruindocampeoes.com.br/…">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
<meta name="theme-color" content="#042D5F">
<meta property="og:type" content="website|article">
<meta property="og:site_name" content="Instituto Construindo Campeões">
<meta property="og:locale" content="pt_BR">
<meta property="og:title" content="…">
<meta property="og:description" content="…">
<meta property="og:url" content="…">
<meta property="og:image" content="…1200×630 absoluta…">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="…">
<meta name="twitter:card" content="summary_large_image">
```

- Canonical **sempre absoluto**, sem query string (exceto paginação, que canonicaliza para si mesma).
- Páginas de filtro (`?pilar=`, `?busca=`) canonicalizam para a URL base e recebem `noindex, follow` — evita conteúdo duplicado por combinação de filtros.
- `og:image` por página: notícia/projeto/evento usam a capa recortada em 1200×630; o resto usa `configuracoes.seo_imagem_og`.
- `/painel/*` → `noindex, nofollow`.

### JSON-LD

**Em todas as páginas** — `NGO` (subtipo de `Organization`), injetado uma vez no layout:

```json
{
  "@context": "https://schema.org",
  "@type": "NGO",
  "name": "Instituto Construindo Campeões",
  "alternateName": "ICC",
  "url": "https://institutoconstruindocampeoes.com.br",
  "logo": "…/logo-quadrada.png",
  "image": "…/og-padrao.jpg",
  "slogan": "Oportunidades que transformam vidas",
  "description": "…",
  "email": "…",
  "telephone": "+55…",
  "taxID": "{cnpj}",
  "address": { "@type": "PostalAddress", "streetAddress": "…",
               "addressLocality": "Goiânia", "addressRegion": "GO",
               "postalCode": "…", "addressCountry": "BR" },
  "geo": { "@type": "GeoCoordinates", "latitude": "…", "longitude": "…" },
  "areaServed": { "@type": "State", "name": "Goiás" },
  "sameAs": ["…instagram…", "…facebook…", "…youtube…", "…linkedin…"],
  "knowsAbout": ["Esporte", "Educação", "Cidadania", "Transformação social"]
}
```

**Home** — `WebSite` com `SearchAction` apontando para `/noticias?busca={search_term_string}`.
**Notícia** — `NewsArticle`: `headline` (≤110), `datePublished`, `dateModified`, `author` (`Organization`), `publisher` com `logo`, `image` (array 16:9, 4:3, 1:1), `articleSection`, `mainEntityOfPage`.
**Evento** — `Event`: `startDate`/`endDate` ISO-8601 com fuso `-03:00`, `location` (`Place` + `PostalAddress`), `eventStatus` (`EventScheduled`), `eventAttendanceMode` (`OfflineEventAttendanceMode`), `organizer`, `isAccessibleForFree`, `offers` quando houver inscrição.
**Projeto** — `WebPage` + `about` referenciando a `NGO`.
**Doe** — `DonateAction` com `recipient` apontando para a `NGO`.
**Todas as internas** — `BreadcrumbList`.

Todo o JSON-LD é gerado em PHP com `json_encode(..., JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)` — sem concatenar string, para não gerar JSON inválido com acento ou aspa no conteúdo.

### robots.txt

Rota Laravel (não arquivo estático) para acompanhar `APP_URL` e `APP_ENV`:

```
User-agent: *
Allow: /
Disallow: /painel
Disallow: /painel/
Disallow: /*?busca=
Disallow: /*?page=
Allow: /*.css$
Allow: /*.js$
Allow: /*.webp$
Allow: /*.avif$

Sitemap: https://institutoconstruindocampeoes.com.br/sitemap.xml
```

Em `APP_ENV != production`, retorna `User-agent: *` / `Disallow: /` — impede indexação de ambiente de teste.

### sitemap.xml

`SitemapController` gerando XML em tempo real, cacheado 6 h e invalidado quando qualquer conteúdo é publicado.

| Conjunto | `priority` | `changefreq` | `lastmod` |
|---|---|---|---|
| `/` | 1.0 | daily | maior `updated_at` do site |
| `/doe` | 0.9 | monthly | — |
| `/sobre-nos` | 0.8 | monthly | `updated_at` dos textos |
| `/noticias`, `/projetos`, `/eventos` | 0.8 | weekly | último item |
| `/contato` | 0.6 | yearly | — |
| notícias | 0.7 | monthly | `updated_at` |
| projetos | 0.7 | monthly | `updated_at` |
| eventos futuros | 0.7 | weekly | `updated_at` |
| eventos passados | 0.4 | yearly | `updated_at` |
| `/politica-de-privacidade` | 0.3 | yearly | — |

Somente conteúdo publicado. Sem `<image:image>` (opcional e ignorado hoje). Se passar de 5.000 URLs, dividir em índice — improvável neste escopo, mas o controller já particiona em 2.000 por arquivo.

### Outros
- HTML semântico: `<header> <nav> <main> <article> <aside> <footer>`, `<time datetime>` em toda data, `<address>` no endereço.
- `<html lang="pt-BR">`.
- Uma `<h1>` por página, hierarquia sem saltos.
- Imagens com `alt` descritivo (obrigatório no painel) — é SEO e acessibilidade ao mesmo tempo.
- Links internos com texto descritivo; zero "clique aqui".
- 404 retorna **404** de verdade (não 200 com página de erro).
- Redirecionamentos 301 para: `http→https`, `www→sem www`, barra final, maiúsculas, e slugs antigos.
- Após o deploy: enviar sitemap no Google Search Console e no Bing Webmaster; validar com Rich Results Test as páginas de notícia e de evento.

---

## 2. Orçamento de performance

Alvos em 4G simulado (Lighthouse mobile), **home**:

| Métrica | Alvo | Limite |
|---|---|---|
| LCP | < 1,8 s | 2,5 s |
| CLS | < 0,03 | 0,10 |
| INP | < 150 ms | 200 ms |
| TTFB | < 400 ms | 800 ms |
| Lighthouse Performance | ≥ 92 | 85 |
| Acessibilidade / Boas práticas / SEO | 100 | 95 |

| Recurso | Orçamento (gzip/br) |
|---|---|
| HTML da home | ≤ 45 KB |
| CSS total | ≤ 22 KB |
| JS total | ≤ 32 KB |
| Fontes (4 arquivos woff2) | ≤ 105 KB |
| Sprite de ícones | ≤ 10 KB |
| Poster do hero (AVIF) | ≤ 40 KB |
| Imagens acima da dobra | ≤ 120 KB somadas |
| **Total da home no primeiro paint** | **≤ 280 KB** |
| Vídeo do hero (carregado depois do `load`) | ≤ 1,2 MB |
| Requisições no primeiro paint | ≤ 14 |

O vídeo **não conta** no orçamento do primeiro paint porque é injetado após o evento `load`, em `requestIdleCallback`, e nunca em conexão lenta/`saveData`/mobile/`reduced-motion`.

---

## 3. Pipeline de imagens

`App\Services\ProcessadorDeImagem`, sobre `intervention/image` ^3.11 com **driver GD** — o Imagick não está instalado, e o GD deste ambiente confirma suporte a **WebP e AVIF** (`gd_info()` verificado), que é tudo de que o pipeline precisa.

> Consequência prática: o GD consome mais memória por imagem que o Imagick. As fotos originais chegam a 6240×4160. `memory_limit` deve ser ≥ 512M para o `midia:otimizar` — definir em `php.ini` ou chamar `ini_set('memory_limit','512M')` no comando. Em lote, processar uma imagem por vez e liberar com `$imagem->destroy()`.

**Ao fazer upload**, para cada imagem:
1. Corrige orientação por EXIF e **remove todo o EXIF** (privacidade + bytes).
2. Recorta na proporção do contexto com `cover()` e gravidade central-superior (rosto tende ao terço superior).
3. Gera as larguras `400, 800, 1200, 1600` (só as ≤ largura original — nunca faz upscale).
4. Para cada largura, grava **AVIF q50**, **WebP q78** e **JPEG q82** (fallback progressivo).
5. Grava `largura`/`altura` na tabela `imagens`.

Convenção de nomes — as variantes derivam do original, não precisam ir ao banco:
```
projetos/2026/08/campeoes-do-amanha-01K2X.jpg          ← original
projetos/2026/08/campeoes-do-amanha-01K2X-800.webp
projetos/2026/08/campeoes-do-amanha-01K2X-800.avif
```

**Entrega** — componente `<x-imagem>`:
```html
<picture>
  <source type="image/avif" srcset="…-400.avif 400w, …-800.avif 800w, …-1200.avif 1200w" sizes="(min-width:1024px) 33vw, 100vw">
  <source type="image/webp" srcset="…-400.webp 400w, …">
  <img src="…-800.jpg" width="800" height="450" alt="…" loading="lazy" decoding="async">
</picture>
```
- `width`/`height` **sempre** presentes (CLS).
- `loading="eager"` + `fetchpriority="high"` apenas no LCP de cada página (poster do hero, capa de notícia, capa de projeto). Todo o resto `lazy`.
- `sizes` correto por contexto — `sizes` errado é a causa mais comum de baixar imagem 3× maior que o necessário.

**Ativos originais** — as 4 fotos de `docs/imgs/` (1,1–4,1 MB, até 6240 px) **nunca** vão para `public/` como estão. O comando `php artisan midia:otimizar` processa-as uma vez, gerando as variantes dos pilares e do poster. Resultado esperado: **~11 MB → ~380 KB** no total entregue.

**Logos**
- `logo_horizontal-header.png` (1272×309, 40 KB) → `logo-horizontal.webp` 336×82 (~7 KB) + variante branca.
- `logo_quadrada.png` (1536×1024, 76 KB) → `logo-quadrada.webp` 240×160 (~9 KB), `favicon.ico` (16/32/48), `apple-touch-icon.png` 180×180, `icon-192.png`, `icon-512.png`, `og-padrao.jpg` 1200×630 (logo centralizada sobre `azul-faixa`).

---

## 4. Vídeo do hero

Origem: `docs/imgs/home-video-bg.mp4` — 1280×720, 10 s, H.264 + AAC, 2,2 MB.

Reencode (comando `midia:otimizar`, via `ffmpeg`):

```bash
# MP4 (H.264) — compatibilidade universal, inclusive Safari
ffmpeg -i docs/imgs/home-video-bg.mp4 -an \
  -c:v libx264 -profile:v high -level 4.0 -crf 28 -preset slow \
  -pix_fmt yuv420p -vf "scale=1280:-2" -movflags +faststart \
  public/estaticos/video/home-hero.mp4

# WebM (VP9) — menor, para quem suporta
ffmpeg -i docs/imgs/home-video-bg.mp4 -an \
  -c:v libvpx-vp9 -crf 36 -b:v 0 -row-mt 1 -vf "scale=1280:-2" \
  public/estaticos/video/home-hero.webm

# Poster — frame 2,5 s (bola em foco, luz cheia)
ffmpeg -ss 2.5 -i docs/imgs/home-video-bg.mp4 -frames:v 1 -q:v 2 \
  public/estaticos/img/hero-poster.jpg
cwebp -q 80 public/estaticos/img/hero-poster.jpg -o public/estaticos/img/hero-poster.webp
# AVIF via ffmpeg (libaom) ou avifenc
```

- `-an` remove o áudio: o vídeo é sempre `muted`, então a trilha AAC era peso puro (~160 KB).
- `+faststart` põe o `moov` no início — o vídeo começa a tocar antes de baixar inteiro.
- Alvos: MP4 ≤ 1,2 MB · WebM ≤ 800 KB · poster AVIF ≤ 40 KB.
- `<video>` recebe `preload="none"` no HTML; os `<source>` são injetados por JS. Sem JS, fica o poster — degradação limpa.
- Servido com `Cache-Control: public, max-age=31536000, immutable` e hash no nome.
- `Accept-Ranges: bytes` habilitado no Apache para permitir seek/streaming.

---

## 5. Fontes

Auto-hospedadas em `public/estaticos/fontes/`. Sem requisição a `fonts.googleapis.com` (uma origem a menos, sem cookie de terceiro, melhor LGPD).

4 arquivos `woff2`, subset `latin` + `latin-ext`:

| Arquivo | Uso | Tamanho aprox. |
|---|---|---|
| `archivo-expanded-800.woff2` | Display | 22 KB |
| `archivo-600.woff2` | Utilitário, painel | 20 KB |
| `source-serif-4-400.woff2` | Corpo | 30 KB |
| `source-serif-4-600.woff2` | Corpo negrito | 30 KB |

- `font-display: swap` em todas.
- **Preload apenas das duas críticas** (display 800 e corpo 400):
  `<link rel="preload" href="…" as="font" type="font/woff2" crossorigin>`
- `size-adjust`/`ascent-override` nas `@font-face` para o fallback (`system-ui`, `Georgia`) ocupar a mesma altura e o swap não gerar CLS.
- Variável só se o arquivo variável ficar menor que a soma dos estáticos; caso contrário, estáticos.

---

## 6. CSS e JS

**CSS** — Tailwind v4 via `@tailwindcss/vite`, purge automático nas views Blade. Um único `app.css`. Sem CSS crítico inline (o arquivo já cabe em 22 KB e é cacheado); `<link rel="preload" as="style">` + `rel="stylesheet"`.

**JS** — um `app.js` (~26 KB gz: Alpine 15 + Embla 2 + glightbox 4 + código próprio 5) e um `painel.js` carregado **só** no painel (Alpine + EasyMDE, ~80 KB gz — não impacta o site público).

- `type="module"` + `defer`. Zero JS bloqueante.
- `hero-video.js` como chunk separado, importado dinamicamente só na home.
- glightbox importado dinamicamente na primeira interação com a galeria.
- Sem jQuery, sem polyfill para navegador que não suporta `IntersectionObserver` (uso: >98%; fallback é o conteúdo já visível).
- Nenhuma leitura de layout em render (`offsetHeight`, `getBoundingClientRect`) — reveals usam `IntersectionObserver`, header usa `scroll` passivo com flag booleana.
- Contador de impacto com `requestAnimationFrame`, cancelado ao sair da viewport.

**Cache e servidor** (`public/.htaccess`)
- `mod_deflate` + `mod_brotli` para html/css/js/svg/json.
- `Cache-Control: max-age=31536000, immutable` para `build/*`, fontes, vídeo e imagens versionadas.
- `Cache-Control: no-cache` no HTML.
- `mod_expires`, `KeepAlive On`, ETag desligado (usa o hash do Vite).
- HTTP/2 quando disponível; `<link rel="preconnect">` só se sobrar algum domínio externo (a meta é zero).
- Cache do Laravel em produção: `config:cache`, `route:cache`, `view:cache`, `event:cache`.
- Cache de consulta: home (10 min), listagens (5 min), sitemap (6 h), configurações (indefinido) — todos invalidados por observer no `save` do model correspondente.
