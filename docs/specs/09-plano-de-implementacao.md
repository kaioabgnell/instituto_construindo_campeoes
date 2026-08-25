# 09 — Plano de Implementação

8 fases. Cada uma entrega algo verificável. Nenhuma fase depende de trabalho futuro para ser conferida.

---

## Fase 0 — Bootstrap do projeto

O ambiente já está pronto (00 §3): PHP 8.1.33 com todas as extensões, MariaDB 10.4.28 rodando, base `instituto_construindo_campeoes` criada e vazia, Node 20, ffmpeg e cwebp. Nada a instalar ou atualizar.

| # | Tarefa |
|---|---|
| 0.1 | `composer create-project laravel/laravel:^10.50 icc-tmp` num diretório temporário; mover o skeleton para a raiz do repositório preservando `.git/`, `.claude/` e `docs/` |
| 0.2 | `composer require intervention/image:^3.11 endroid/qr-code:^5.1 league/commonmark:^2.10 mews/purifier:^3.4` |
| 0.3 | `npm install -D vite@^5.4 laravel-vite-plugin@^1.3 tailwindcss@^4.3 @tailwindcss/vite@^4.3` e `npm install alpinejs@^3.14 @alpinejs/collapse @alpinejs/intersect embla-carousel@^8.5 glightbox@^3.3 easymde@^2.18` |
| 0.4 | `vite.config.js` com o plugin do Tailwind v4; `resources/css/app.css` com o bloco `@theme` dos tokens de 01 §2 |
| 0.5 | `.env` exatamente como em 00 §3.2 (a conexão informada pelo cliente); `php artisan key:generate` |
| 0.6 | `config/database.php`: confirmar `charset utf8mb4` e `collation utf8mb4_unicode_ci` (padrão do Laravel 10 — correto para MariaDB) |
| 0.7 | `config/app.php`: `locale pt_BR`, `timezone America/Sao_Paulo`; `config/instituto.php` com as constantes do projeto |
| 0.8 | `php.ini` ou o comando `midia:otimizar` com `memory_limit ≥ 512M` (GD e fotos de 6240 px — ver 06 §3) |
| 0.9 | `.gitignore` cobrindo `/vendor`, `/node_modules`, `.env`, `/public/build`, `/public/midia`, `/storage/app/public/*`, `.DS_Store` |
| 0.10 | Primeiro commit — o repositório está sem commits até aqui |

**Aceite:**
```bash
php artisan --version          # Laravel Framework 10.50.x
php artisan serve              # responde em http://localhost:8000
php artisan db:show            # conecta na base instituto_construindo_campeoes
npm run build                  # compila sem erro
```

> Cuidado no passo 0.1: `composer create-project` na raiz falha porque o diretório não está vazio. Criar fora e mover é o caminho seguro — e conferir que `docs/`, `.claude/` e `.git/` sobreviveram antes de commitar.

## Fase 1 — Fundação de dados

| # | Tarefa |
|---|---|
| 1.1 | 16 migrations da spec 03 |
| 1.2 | 14 models com `$fillable`, casts, relações, scopes, trait `TemSlug` |
| 1.3 | Seeders: admin, configurações, textos, categorias, tipos de evento, números |
| 1.4 | `ConteudoDemoSeeder` com o conteúdo da spec 08 §3 |
| 1.5 | `App\Services\ProcessadorDeImagem` |
| 1.6 | Comando `midia:otimizar` (ffmpeg + variantes das 4 fotos + logos + favicons) |
| 1.7 | `php artisan queue:table` + migration (a fila `database` precisa da tabela `jobs` já em dev, para o e-mail de contato) |
| 1.8 | `storage:link` |

**Aceite:** `php artisan migrate:fresh --seed` roda limpo; `tinker` retorna 8 notícias, 6 projetos, 8 eventos; `public/estaticos/` tem vídeo, poster e variantes dentro do orçamento da spec 06 §2.

---

## Fase 2 — Design system e componentes

| # | Tarefa |
|---|---|
| 2.1 | Fontes auto-hospedadas + `@font-face` com métricas de fallback |
| 2.2 | `app.css`: `@theme`, reset, escala tipográfica, `.faixa`, `.prose`, foco visível, `prefers-reduced-motion` |
| 2.3 | Sprite de ícones (`npm run icons`) com o inventário fechado da spec 01 §8 |
| 2.4 | `layouts/site` com SEO, preloads, skip-link |
| 2.5 | Componentes globais: `botao`, `eyebrow`, `titulo-secao`, `grau`, `no-faixa`, `icone`, `imagem`, `revelar`, `migalhas`, `estado-vazio`, `paginacao` |
| 2.6 | `cabecalho` + `menu-mobile` + `rodape` |
| 2.7 | `botao-whatsapp` e `aviso-cookies` |
| 2.8 | `app.js`: Alpine, reveals, header no scroll, contador, copiar, consentimento |

**Aceite:** uma página de amostra interna renderiza todos os componentes em todos os estados (repouso, hover, foco, ativo, desabilitado, erro, vazio), navegável só por teclado, e o inspetor não mostra requisição a domínio de terceiro.

**Consulta às MCPs nesta fase:** `shadcn` para a estrutura e os estados de botão, input, select, tabs, dialog, dropdown, badge, table, pagination; `magic` (21st.dev) para o hero com vídeo, o alternador de abas, o carrossel de depoimentos e os painéis de pilar com reveal. Em ambos os casos o markup/Tailwind é portado para Blade + Alpine — nenhuma dependência React entra no projeto.

---

## Fase 3 — Páginas públicas

| # | Tarefa | Spec |
|---|---|---|
| 3.1 | Rotas públicas, controllers, route model binding por slug | 02 §2 |
| 3.2 | **Home** — hero com vídeo, abertura orquestrada, controle de pausa, carrossel | 04 §2.1–2.2 |
| 3.3 | Home — demais 8 seções | 04 §2.3–2.10 |
| 3.4 | **Sobre Nós** — 8 seções, incluindo galeria com lightbox | 04 §3 |
| 3.5 | **Notícias** — listagem com busca, categorias, paginação | 04 §4.1 |
| 3.6 | Notícia interna — `.prose`, compartilhar, galeria, relacionadas | 04 §4.2 |
| 3.7 | **Projetos** — listagem, filtros, abas | 04 §5.1 |
| 3.8 | Projeto interno — ficha técnica, galeria, eventos vinculados | 04 §5.2 |
| 3.9 | **Eventos** — agenda agrupada por mês, filtros de período, `.ics` | 04 §5.3–5.4 |
| 3.10 | **Contato** — formulário, validação, e-mail, mapa com consentimento | 04 §6 |
| 3.11 | **Doe** — `GeradorPix`, QR SVG, copiar, valores, transparência | 04 §7 |
| 3.12 | Política de Privacidade, 404, 500, 419 | 04 §8, 02 §5 |

**Aceite por página:** responsiva em 360 / 768 / 1024 / 1440 px sem scroll horizontal; navegável por teclado com foco sempre visível; todo estado vazio testado esvaziando a tabela correspondente; formulário de contato gera registro no banco **e** e-mail; QR do PIX lido com sucesso pelo aplicativo de um banco real.

---

## Fase 4 — Painel administrativo

| # | Tarefa |
|---|---|
| 4.1 | Login, middlewares `admin`/`convidado`, throttle, logout POST |
| 4.2 | `layouts/painel`: sidebar, topbar, flash, drawer mobile |
| 4.3 | Dashboard com 6 métricas + 2 listas + alerta de senha padrão |
| 4.4 | Componentes do painel: `tabela`, `campo`, `editor`, `upload-imagem`, `upload-galeria`, `confirmar-exclusao`, `alerta`, `cartao-metrica` |
| 4.5 | CRUD Banners (com campos condicionais de vídeo e pré-visualização) |
| 4.6 | CRUD Notícias + Categorias (agendamento, destaque, galeria, SEO, pré-visualização assinada) |
| 4.7 | CRUD Projetos |
| 4.8 | CRUD Eventos (validação de datas, vínculo com projeto) |
| 4.9 | CRUD Galerias com gerenciador de imagens |
| 4.10 | CRUD Equipe, Depoimentos, Números de impacto |
| 4.11 | Edição de Textos institucionais |
| 4.12 | Configurações com abas, validação por chave e pré-visualização de PIX/WhatsApp |
| 4.13 | Contatos: caixa de entrada, leitura, notas, marcar, exportar CSV |
| 4.14 | Lixeira + restauração + expurgo agendado |
| 4.15 | `/painel/conta` para troca de senha |

**Aceite:** para cada um dos 11 módulos, o ciclo criar → editar → excluir funciona e reflete no site público; toda exclusão passa por modal; upload gera as variantes; `alt` obrigatório impede o salvamento; CSV abre correto no Excel pt-BR.

---

## Fase 5 — SEO técnico

| # | Tarefa |
|---|---|
| 5.1 | `App\Services\Seo`: title, description, canonical, OG, Twitter |
| 5.2 | JSON-LD: `NGO`, `WebSite`+`SearchAction`, `NewsArticle`, `Event`, `BreadcrumbList`, `DonateAction` |
| 5.3 | `SitemapController` com prioridades e cache |
| 5.4 | `robots.txt` por rota, com variação por ambiente |
| 5.5 | `noindex` em filtros e no painel; `rel prev/next` na paginação |
| 5.6 | Redirecionamentos 301 (HTTPS, www, barra final, caixa, slugs antigos) + tabela `redirecionamentos` |
| 5.7 | Favicons, `apple-touch-icon`, `site.webmanifest`, `og-padrao.jpg` |

**Aceite:** `/sitemap.xml` valida como XML e lista todo o conteúdo publicado (e nada de rascunho); Rich Results Test passa sem erro em uma notícia e em um evento; `curl -I` confirma os 301; `/robots.txt` mostra a versão de produção só com `APP_ENV=production`.

---

## Fase 6 — Performance

| # | Tarefa |
|---|---|
| 6.1 | Auditar `sizes` de cada `<x-imagem>` por contexto |
| 6.2 | `hero-video.js`: injeção condicional pós-`load`, `requestIdleCallback` |
| 6.3 | `.htaccess`: brotli/gzip, `Cache-Control`, `Accept-Ranges`, HTTP/2 |
| 6.4 | Import dinâmico do glightbox; chunk separado do hero |
| 6.5 | Cache de consultas + observers de invalidação |
| 6.6 | `content-visibility: auto` em listagens longas |
| 6.7 | Rodar Lighthouse mobile nas 6 páginas e fechar o gap até o orçamento |
| 6.8 | Revisão contra a skill `web-design-guidelines` (roda a skill sobre as views) |

**Aceite:** Lighthouse mobile ≥ 92 em performance e 100 em acessibilidade, boas práticas e SEO nas 6 páginas; orçamento da spec 06 §2 respeitado (medir com a aba Network, sem cache); zero achado da skill `web-design-guidelines` em severidade alta.

---

## Fase 7 — LGPD, segurança e conteúdo final

| # | Tarefa |
|---|---|
| 7.1 | Banner de cookies com 3 ações e painel de categorias |
| 7.2 | GA4 e Maps condicionados ao consentimento |
| 7.3 | Texto da Política de Privacidade (12 seções) |
| 7.4 | Anti-spam: honeypot, time-trap, throttle, validação estrita |
| 7.5 | Middleware `HeadersSeguranca` com CSP + nonce |
| 7.6 | Hardening de upload (mime real, `.htaccess` em `midia/`, EXIF, sem SVG) |
| 7.7 | `HTMLPurifier` no corpo de todo texto rico |
| 7.8 | Comando `contatos:limpar` (retenção 24 meses) + agendador |
| 7.9 | Substituir os `[PLACEHOLDER]` pelos dados reais |
| 7.10 | Revisão de todos os textos institucionais com o instituto |

**Aceite:** sem consentimento, a aba Network não registra **nenhuma** requisição para domínio do Google; CSP sem violação no console; um POST forjado sem CSRF é rejeitado; upload de `.php` renomeado para `.jpg` é rejeitado pela checagem de mime.

---

## Fase 8 — Deploy

| # | Tarefa |
|---|---|
| 8.1 | Confirmar **PHP 8.1+** e MySQL 5.7+/MariaDB 10.3+ na hospedagem; conferir as extensões de 00 §3 (com atenção a `gd` com WebP/AVIF e `intl`) |
| 8.2 | `DocumentRoot` → `public/`; SSL + HSTS |
| 8.3 | `.env` de produção (`APP_DEBUG=false`, `APP_KEY` novo, SMTP real) |
| 8.4 | `migrate --force` + seeders de configuração (sem o demo) |
| 8.5 | `optimize`, `storage:link`, permissões de `storage/` e `bootstrap/cache/` |
| 8.6 | Cron do Laravel (`schedule:run` a cada minuto) e worker de fila (`queue:work` via supervisor ou cron); tabela `jobs` criada por `queue:table` |
| 8.7 | Backup automático de banco e mídia, com restauração testada |
| 8.8 | Sitemap no Search Console e no Bing; GA4 configurado |
| 8.9 | Percorrer o checklist de go-live (spec 07 §4) |

**Aceite:** checklist de go-live 100% marcado.

---

## Estimativa

| Fase | Esforço |
|---|---|
| 0 — Bootstrap | 0,5 dia |
| 1 — Dados | 1,5 dia |
| 2 — Design system | 2,5 dias |
| 3 — Páginas públicas | 5 dias |
| 4 — Painel | 5 dias |
| 5 — SEO | 1 dia |
| 6 — Performance | 1,5 dia |
| 7 — LGPD e conteúdo | 1,5 dia |
| 8 — Deploy | 1 dia |
| **Total** | **≈ 19,5 dias** de desenvolvimento |

---

## Pendências que dependem do instituto

| # | Pendência | Bloqueia |
|---|---|---|
| P1 | **Perfil do instituto**: esportivo/educacional (adotado) ou cultural? O texto de missão enviado é cultural e turístico, mas a marca é esportiva. Ver spec 08 §topo. | Direção visual e os 4 pilares |
| P2 | Dados reais: CNPJ, endereço, telefone, WhatsApp, e-mail, chave PIX e tipo, dados bancários | Fase 7.9 e go-live |
| P3 | Textos institucionais reais: história, missão, visão, valores, ano de fundação | Fase 7.10 |
| P4 | Números de impacto reais | Fase 7.10 |
| P5 | Fotos e nomes da diretoria e da equipe, com autorização de uso de imagem | Fase 4.10 |
| P6 | Autorizações de uso de imagem das crianças fotografadas em notícias e galerias | Publicação de qualquer foto de menor |
| P7 | Contas de redes sociais (Instagram, Facebook, YouTube, LinkedIn) | Rodapé e `sameAs` do JSON-LD |
| P8 | Domínio registrado, DNS e hospedagem com **PHP 8.1+** | Fase 8 |
| P9 | Conta SMTP para o e-mail transacional (não usar `mail()` do PHP — cai em spam) | Fase 3.10 |
| P10 | Revisão jurídica da Política de Privacidade e nome do encarregado (DPO) | Go-live |
| P11 | Percentuais reais do bloco "Para onde vai sua doação" | Fase 7.10 |
| P12 | Acervo próprio de fotos: as 4 imagens atuais são de banco e vão se repetir muito | Qualidade visual |
| P13 | **Upgrade de PHP, quando fizer sentido.** O Laravel 10 saiu do suporte de segurança em fev/2025. Subir o servidor para PHP 8.2 abre Laravel 11/12; 8.3 abre o 13. O que muda é o *skeleton* (`app/Http/Kernel.php` → `bootstrap/app.php`), não a aplicação — as specs foram escritas para sobreviver a essa migração | Segurança a médio prazo |
