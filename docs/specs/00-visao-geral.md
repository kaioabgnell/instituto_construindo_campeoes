# 00 — Visão Geral, Stack e Decisões

**Projeto:** Site institucional — Instituto Construindo Campeões
**Domínio:** `https://institutoconstruindocampeoes.com.br`
**Slogan:** Oportunidades que transformam vidas.
**Pilares:** Esporte · Educação · Cidadania · Transformação
**Local:** Estado de Goiás (GO)
**Data da spec:** 25/08/2026

---

## 1. Índice das specs

| # | Arquivo | Conteúdo |
|---|---|---|
| 00 | `00-visao-geral.md` | Escopo, stack, ambiente, estrutura de pastas |
| 01 | `01-design-system.md` | Cores, tipografia, escala, componentes, ícones, motion |
| 02 | `02-arquitetura-e-rotas.md` | Sitemap, URLs, navegação, redirecionamentos |
| 03 | `03-modelo-de-dados.md` | Tabelas, migrations, relações, seeders |
| 04 | `04-paginas-publicas.md` | Spec seção a seção das 6 páginas + componentes globais |
| 05 | `05-painel-admin.md` | Login, layout, 11 módulos CRUD, tabelas, validações |
| 06 | `06-seo-e-performance.md` | SEO técnico, sitemap, robots, JSON-LD, budget, imagens |
| 07 | `07-lgpd-e-seguranca.md` | Cookies, privacidade, anti-spam, hardening |
| 08 | `08-conteudo-e-copy.md` | Todos os textos institucionais adaptados |
| 09 | `09-plano-de-implementacao.md` | Backlog em 8 fases com critérios de aceite |
| 10 | `10-referencias.md` | Referências de design e componentes |

---

## 2. Decisões travadas

| Decisão | Escolha | Motivo |
|---|---|---|
| Stack | Laravel + Blade + Tailwind + Alpine.js | Roda em Apache/XAMPP e em hospedagem compartilhada cPanel; SSR nativo = SEO e LCP excelentes; painel admin sem SPA |
| Banco | **MariaDB 10.4.28** do XAMPP, base `instituto_construindo_campeoes` | Já criada e vazia; conexão definida pelo cliente |
| Dados de contato | **Placeholders** marcados `[PLACEHOLDER]` | Tudo editável no painel; cliente substitui sem tocar em código |
| Domínio | `institutoconstruindocampeoes.com.br` | Em `APP_URL`, trocável em 1 linha |
| Escopo | Apenas as 6 páginas + login/painel + política de privacidade | Conforme definido |
| Pagamento | **Sem gateway.** PIX estático + QR Code gerado no servidor | Conforme definido |
| Servidor de dev | `php artisan serve` em `http://localhost:8000` | O Apache do XAMPP carrega `libphp.so` na versão 8.0.28, incompatível com Laravel 10. Ver §3. |
| Ícones | Font Awesome 6 Free, self-hosted como **sprite SVG com subset** | Pedido do cliente + performance (≈8 KB vs 400 KB do webfont completo) |
| Emojis | **Proibidos** em toda a interface | Pedido do cliente |
| Testes E2E | Sem Playwright | Conforme definido |
| Idioma | pt-BR único (`lang="pt-BR"`) | Sem i18n |

---

## 3. Ambiente e versões

Ambiente verificado em 25/08/2026. **Nada precisa ser instalado ou atualizado** — a stack foi escolhida para o que já está rodando.

| Item | Instalado | Situação |
|---|---|---|
| PHP CLI (`php`) | **8.1.33** (`/usr/local/etc/php/8.1/php.ini`) | ✅ Alvo do projeto |
| Extensões PHP | bcmath, ctype, curl, dom, exif, fileinfo, filter, gd, hash, intl, json, mbstring, openssl, pdo_mysql, session, tokenizer, xml, zip | ✅ Cobre tudo que o Laravel 10 exige |
| GD | WebP **sim**, AVIF **sim**, JPEG, PNG, FreeType | ✅ Pipeline de imagem completo sem Imagick |
| Imagick | ausente | ℹ️ Intervention Image usa o **driver GD** |
| MariaDB (XAMPP) | **10.4.28**, rodando | ✅ |
| Base `instituto_construindo_campeoes` | existe, **vazia**, `utf8mb4` | ✅ |
| Composer | 2.7.2 | ✅ |
| Node / npm | 20.19.2 / 10.8.2 | ✅ Atende ao Tailwind v4 |
| ffmpeg / cwebp | disponíveis | ✅ Pipeline de vídeo e imagem |
| Apache do XAMPP | **não está rodando**; `httpd.conf` carrega `libphp.so` (PHP 8.0.28) | ⚠️ Não serve o projeto. Ver §3.3. |

### 3.1 Versão do Laravel

O PHP 8.1 determina a linha do framework:

| Laravel | Requer PHP | Serve aqui? |
|---|---|---|
| 13 | ^8.3 | ✗ |
| 12 | ^8.2 | ✗ |
| 11 | ^8.2 | ✗ |
| **10** | **^8.1** | ✓ |

Resolução confirmada por `composer update --dry-run` com `"php": "^8.1"` → **`laravel/framework v10.50.3`**. É a versão-alvo.

> ⚠️ **Registro único, para constar:** o Laravel 10 saiu do suporte de segurança em fevereiro de 2025 — não recebe mais correções de vulnerabilidade. O projeto segue nele conforme sua decisão de manter o PHP 8.1. Mitigações adotadas nas specs, que reduzem a superfície de risco sem mudar a stack: painel de usuário único sem rotas de registro/reset (07 §4), CSP com nonce, `HTMLPurifier` em todo texto rico, validação de upload por mime real, e nenhuma dependência de terceiro no front-end público. **Caminho de saída, quando quiser:** subir para PHP 8.2 permite Laravel 11/12 com pouquíssima alteração de código — o que muda é o *skeleton* (§4), não a aplicação. Registrado como pendência P13 na spec 09.

Um efeito colateral favorável de ficar no Laravel 10: o `config/database.php` dele usa `utf8mb4_unicode_ci` como collation padrão, que é o correto para MariaDB. O Laravel 11+ mudou o padrão para `utf8mb4_0900_ai_ci`, que **não existe** no MariaDB e quebraria as migrations neste banco.

### 3.2 Conexão do banco (`.env`)

```dotenv
APP_NAME="Instituto Construindo Campeões"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=instituto_construindo_campeoes
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
QUEUE_CONNECTION=database
SESSION_DRIVER=file
CACHE_DRIVER=file

MAIL_MAILER=log     # em dev; SMTP real em produção (pendência P9)
```

> ⚠️ Detalhe do Laravel 10: as chaves `APP_LOCALE`, `APP_FALLBACK_LOCALE` e `APP_TIMEZONE` **não** são lidas do `.env` nesta versão — o skeleton slim que as introduziu é do Laravel 11. Aqui elas se definem direto em `config/app.php` (`'locale' => 'pt_BR'`, `'timezone' => 'America/Sao_Paulo'`). Colocá-las no `.env` seria um no-op silencioso. Pelo mesmo motivo a chave de cache é `CACHE_DRIVER` e não `CACHE_STORE`.

Em produção, `APP_URL=https://institutoconstruindocampeoes.com.br`, `APP_ENV=production`, `APP_DEBUG=false` e credenciais próprias de banco — `root` sem senha só existe no XAMPP local.

### 3.3 Como o site roda

**Desenvolvimento:** `php artisan serve` → `http://localhost:8000`, usando o PHP 8.1.33 do CLI. O XAMPP continua ligado apenas para o MariaDB.

O Apache do XAMPP **não** serve este projeto: seu `httpd.conf` carrega `libphp.so` na versão 8.0.28, abaixo do `^8.1` exigido pelo Laravel 10. Se em algum momento você quiser servir por Apache local, há dois caminhos — apontar o `DocumentRoot` para `public/` **depois** de trocar o módulo PHP do XAMPP para 8.1+, ou usar o Apache como proxy reverso para o `artisan serve`. Nenhum dos dois é necessário para desenvolver.

**Produção:** Apache ou Nginx com `DocumentRoot` em `public/` e PHP 8.1+ (pendência P8).

### 3.4 Notas de MariaDB 10.4

| Ponto | Situação |
|---|---|
| Collation da base | Está `utf8mb4_general_ci`. As migrations declaram **`utf8mb4_unicode_ci` por tabela** — ordenação correta de `ç`, `ã`, `é` em `ORDER BY titulo`. Ver spec 03 §1. |
| Tamanho de índice | InnoDB do 10.4 com `ROW_FORMAT=DYNAMIC` aceita prefixo de 3072 bytes. `slug varchar(220)` unique = 880 bytes. **Não** é preciso `Schema::defaultStringLength(191)`. |
| Tipo `JSON` | No MariaDB é alias de `LONGTEXT`. O modelo de dados não usa colunas JSON. |
| Busca de notícias | `LIKE %termo%` com índice em `(status, publicado_em)`. Volume esperado (dezenas de registros) não justifica `FULLTEXT`; se passar de ~2.000 notícias, migrar para índice `FULLTEXT` (suportado pelo InnoDB desde o 10.0.5). |
| Versão mínima | Laravel 10 dá suporte a MariaDB 10.3+. ✓ |

### 3.5 Dependências

**Composer** — versões resolvidas e confirmadas em PHP 8.1:

| Pacote | Versão | Uso |
|---|---|---|
| `laravel/framework` | `^10.50` | Framework |
| `intervention/image` | `^3.11` | Redimensionar, WebP/AVIF, driver GD |
| `endroid/qr-code` | `^5.1` | QR Code do PIX em SVG |
| `league/commonmark` | `^2.10` | Markdown → HTML do editor |
| `mews/purifier` | `^3.4` | Sanitização do HTML (wrapper do HTMLPurifier) |
| `laravel/tinker` | `^2.9` | Dev |

Removidos em relação ao rascunho anterior: `spatie/laravel-sluggable` e `spatie/laravel-sitemap`. As specs já definem uma trait `TemSlug` própria (transliteração pt-BR, spec 02 §5) e um `SitemapController` próprio (spec 06 §1) — os dois pacotes seriam dependências a mais fazendo menos.

Fora do projeto: Livewire, Inertia, Jetstream, Breeze. Auth é escrita à mão — é um único usuário (spec 05 §2).

**NPM**

| Pacote | Versão | Nota |
|---|---|---|
| `vite` | `^5.4` | Tailwind v4 exige Vite ≥5.2 |
| `laravel-vite-plugin` | `^1.3` | |
| `tailwindcss` + `@tailwindcss/vite` | `^4.3` | Config em CSS (`@theme`), sem `tailwind.config.js` |
| `alpinejs` | `^3.14` | |
| `@alpinejs/collapse`, `@alpinejs/intersect` | `^3.14` | |
| `embla-carousel` | `^8.5` | Banners e depoimentos |
| `glightbox` | `^3.3` | Lightbox das galerias |
| `easymde` | `^2.18` | Editor Markdown do painel |

Sem Framer Motion, sem GSAP, sem jQuery. Movimento é CSS `transform`/`opacity` + `IntersectionObserver` (spec 01 §6).

> Tailwind v4 tem alvo de navegador Safari 16.4+ / Chrome 111+. Aceitável para 2026 e coerente com o uso de AVIF.

## 4. Estrutura de diretórios

```
instituto_construindo_campeoes/
├── app/
│   ├── Console/
│   │   ├── Kernel.php                   # ← Laravel 10: agendamento aqui
│   │   └── Commands/
│   │       ├── GerarSitemap.php
│   │       ├── LimparContatos.php
│   │       └── OtimizarMidia.php        # ffmpeg + cwebp
│   ├── Exceptions/Handler.php           # 404/500/419 customizados
│   ├── Http/
│   │   ├── Kernel.php                   # ← Laravel 10: middleware registrado aqui
│   │   ├── Controllers/
│   │   │   ├── Site/                    # HomeController, SobreController,
│   │   │   │                            # NoticiaController, ProjetoController,
│   │   │   │                            # EventoController, ContatoController,
│   │   │   │                            # DoeController, SitemapController
│   │   │   └── Painel/                  # AuthController, DashboardController,
│   │   │                                # BannerController, NoticiaController, …
│   │   ├── Middleware/
│   │   │   ├── AdminAutenticado.php
│   │   │   └── HeadersSeguranca.php
│   │   └── Requests/                    # FormRequests por módulo
│   ├── Models/
│   │   ├── Banner.php  Noticia.php  Categoria.php  Projeto.php  Evento.php
│   │   ├── Depoimento.php  MembroEquipe.php  Galeria.php  Imagem.php
│   │   ├── NumeroImpacto.php  TextoInstitucional.php  Configuracao.php
│   │   ├── Contato.php  User.php
│   ├── Services/
│   │   ├── ProcessadorDeImagem.php      # variantes + WebP/AVIF
│   │   ├── GeradorPix.php               # BR Code EMV + QR SVG
│   │   └── Seo.php                      # meta tags + JSON-LD
│   ├── Providers/                       # AppServiceProvider, RouteServiceProvider
│   └── View/Components/                 # Blade components (ver spec 01 §5)
├── config/instituto.php                 # constantes do projeto
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── UsuarioAdminSeeder.php
│       ├── ConfiguracaoSeeder.php
│       ├── TextoInstitucionalSeeder.php
│       └── ConteudoDemoSeeder.php        # notícias, projetos, eventos fictícios
├── docs/
│   ├── imgs/                            # ativos originais (fora do build)
│   └── specs/                           # estas specs
├── public/
│   ├── build/                           # Vite
│   ├── icons/sprite.svg                 # subset Font Awesome
│   ├── midia/                           # uploads (symlink → storage/app/public)
│   └── estaticos/
│       ├── video/home-hero.{mp4,webm}
│       ├── img/hero-poster.{avif,webp,jpg}
│       └── img/pilares/…
├── resources/
│   ├── css/app.css
│   ├── js/
│   │   ├── app.js
│   │   ├── hero-video.js
│   │   └── painel.js
│   └── views/
│       ├── layouts/{site,painel}.blade.php
│       ├── componentes/                 # header, footer, whatsapp, cookies, cards…
│       ├── site/{home,sobre,noticias,projetos,eventos,contato,doe,privacidade}
│       └── painel/{auth,dashboard,banners,noticias,…}
├── routes/{web.php, painel.php, console.php}
└── storage/app/public/                  # uploads originais + variantes
```

---

## 5. Fora de escopo (registrado para evitar retrabalho)

- Gateway de pagamento, recorrência, carrinho, emissão de recibo fiscal.
- Multiusuário, papéis/permissões, log de auditoria por usuário.
- Multi-idioma, área de membros, e-commerce, blog com comentários.
- Newsletter, página de transparência, cadastro de voluntários (avaliados e excluídos do escopo).
- Integração com CRM, RD Station, Mailchimp, WhatsApp Business API.
- App mobile, PWA offline.
