# 07 — LGPD, Privacidade e Segurança

## 1. Aviso de cookies

Barra fixa na base da tela, acima do botão do WhatsApp (que sobe 88 px enquanto ela está visível).

```
┌──────────────────────────────────────────────────────────────────────┐
│ Este site usa cookies para funcionar e, com sua autorização, para    │
│ entender como as páginas são usadas. Você escolhe.                   │
│ Política de Privacidade ↗                                            │
│              [ Gerenciar ]  [ Recusar ]  [ Aceitar todos ]           │
└──────────────────────────────────────────────────────────────────────┘
```

- Fundo `azul-noite`, texto branco, `.faixa--fina` em `ouro` no topo.
- Três ações reais. **"Recusar" tem o mesmo peso visual de "Aceitar"** — a LGPD exige que negar seja tão fácil quanto consentir. Nada de "Recusar" como link cinza minúsculo.
- Não bloqueia o conteúdo (sem overlay modal): o site é público e informativo.
- `role="dialog"` com `aria-labelledby`, foco não é roubado (o usuário pode ler a página antes de decidir), mas a barra é alcançável por `Tab` logo após o skip-link.
- "Gerenciar" abre um painel com as categorias:

| Categoria | Estado | Cookies |
|---|---|---|
| **Necessários** | sempre ativos, toggle desabilitado com explicação | `XSRF-TOKEN`, `laravel_session`, `icc_consentimento` |
| **Análise** | opt-in, desligado por padrão | `_ga`, `_ga_*` (só após aceite) |

- Sem categoria "marketing"/"publicidade" — o site não faz remarketing. Não listar o que não existe.
- Decisão gravada em `localStorage` (`icc_consentimento`: `{versao, analise, data}`) **e** num cookie `icc_consentimento` de 12 meses (para o servidor decidir se injeta o GA4).
- Revalidação: se `versao` da política mudar, a barra reaparece.
- Link permanente "Preferências de cookies" no rodapé — o usuário precisa poder mudar de ideia.

**Consequências práticas do consentimento**
- GA4 (`configuracoes.seo_ga4_id`) só é injetado com `analise = true`. Sem consentimento, **nenhum** script do Google carrega.
- O iframe do Google Maps na página de Contato fica atrás de um placeholder com botão "Carregar mapa" até o aceite (o embed seta cookies do Google). Após o aceite, carrega direto.
- Fontes são auto-hospedadas justamente para não vazar IP para o Google em toda visita.
- Nenhum pixel de Meta, nenhum CDN de terceiro, nenhum chat widget.

## 2. Política de Privacidade — `/politica-de-privacidade`

Conteúdo editável em `textos_institucionais.privacidade`. Seções obrigatórias, com âncoras:

1. **Quem é o controlador** — razão social, CNPJ, endereço, e-mail do encarregado.
2. **Encarregado (DPO)** — nome/cargo e e-mail `privacidade@institutoconstruindocampeoes.com.br`.
3. **Quais dados coletamos** — tabela: formulário de contato (nome, e-mail, telefone opcional, assunto, mensagem) e dados técnicos (IP, navegador, data/hora).
4. **Para que usamos** — responder a mensagem; segurança e prevenção de abuso; medição agregada de audiência (com consentimento).
5. **Base legal** (art. 7º LGPD) — consentimento (art. 7º, I) para o formulário e para a análise; legítimo interesse (art. 7º, IX) para segurança e registro de IP anti-spam.
6. **Compartilhamento** — nenhum dado é vendido. Terceiros envolvidos: provedor de hospedagem, provedor de e-mail e, com consentimento, Google Analytics e Google Maps.
7. **Cookies** — a tabela da §1.
8. **Retenção** — mensagens de contato por **24 meses** a contar do envio; registros técnicos por 6 meses (art. 15 do Marco Civil); depois, expurgo automático.
9. **Seus direitos** (art. 18) — confirmação, acesso, correção, anonimização, portabilidade, eliminação, informação sobre compartilhamento e revogação do consentimento. Como exercer: e-mail do encarregado, resposta em até 15 dias.
10. **Segurança** — HTTPS, senha com hash, acesso restrito ao painel, backup.
11. **Menores de idade** — o instituto atende crianças e adolescentes. O site **não** coleta dados de menores. Fotos de crianças publicadas em notícias e galerias exigem autorização de uso de imagem assinada pelo responsável, arquivada pelo instituto. **Esta cláusula é obrigatória neste projeto** e precisa constar também no processo interno de upload.
12. **Alterações** e **data da última atualização**.

Comando agendado `contatos:limpar` roda diariamente e apaga `contatos` com `created_at < now()->subMonths(24)`.

> ⚠️ Ponto de atenção jurídica: o texto gerado é um rascunho técnico completo, mas **precisa de revisão por advogado** antes de publicar, e os dados do controlador e do encarregado precisam ser reais. Registrado como pendência no plano (spec 09, Fase 7).

## 3. Anti-spam no formulário

Sem CAPTCHA visível por padrão — quatro camadas silenciosas já resolvem praticamente todo o spam de formulário simples, sem prejudicar acessibilidade nem vazar dados para o Google:

1. **Honeypot** — campo `<input name="site_web">` escondido com `position: absolute; left: -9999px` (nunca `display:none`, que alguns bots detectam), com `tabindex="-1"`, `autocomplete="off"` e `aria-hidden="true"`. Preenchido → descarta silenciosamente com resposta 200 de sucesso falso (não informa ao bot que foi detectado).
2. **Time-trap** — campo oculto com o timestamp assinado da renderização. Envio em **menos de 3 segundos** → descarta. Mais de 2 horas → pede recarregar a página (token expirado).
3. **Rate limit** — `throttle:5,10` (5 envios por 10 min por IP) na rota, mais um limite por e-mail (3 por hora) via `RateLimiter`.
4. **Validação estrita** — e-mail com checagem de DNS (`email:rfc,dns`), bloqueio de URLs no campo `nome`, limite de 3 links no corpo da mensagem, rejeição de mensagem com >60% de caracteres não-latinos, e lista de bloqueio de termos configurável.

**Opcional, se o spam furar:** Cloudflare Turnstile (gratuito, sem puzzle, sem cookie de rastreio, não é do Google). Ativa-se preenchendo `TURNSTILE_SITE_KEY`/`TURNSTILE_SECRET` no `.env` — o campo aparece automaticamente. Deliberadamente **não** reCAPTCHA: exige consentimento de cookie do Google antes do formulário funcionar, o que trava o fluxo.

Nenhuma dessas camadas usa JavaScript como única defesa — todas validam no servidor.

## 4. Segurança da aplicação

### Autenticação
- Um único usuário; rotas de registro, verificação e reset de senha **não existem**.
- `bcrypt` cost 12.
- `throttle:5,1` no login por IP + e-mail; erro genérico; `session()->regenerate()` no sucesso.
- Logout por `POST` com CSRF.
- Cookie de sessão `HttpOnly`, `Secure` (prod), `SameSite=Lax`.
- Tela `/painel/conta` para troca de senha: exige a senha atual, mínimo 12 caracteres, e valida contra a lista de senhas comprometidas (`Password::min(12)->uncompromised()`).
- **Senha padrão:** `admin@123` é semeada conforme solicitado. Enquanto `senha_alterada_em` for nulo, todas as telas do painel exibem um alerta `ouro` não-dispensável: *"Você ainda está usando a senha padrão. Troque agora."* com link. É a mitigação sem alterar o requisito.

### Cabeçalhos (middleware `HeadersSeguranca`)
```
Content-Security-Policy: default-src 'self';
  script-src 'self' 'nonce-{...}' https://www.googletagmanager.com;
  style-src 'self' 'unsafe-inline';
  img-src 'self' data: https://www.google-analytics.com https://*.googleapis.com https://*.gstatic.com;
  font-src 'self';
  media-src 'self';
  frame-src https://www.google.com https://maps.google.com;
  connect-src 'self' https://www.google-analytics.com;
  form-action 'self'; base-uri 'self'; object-src 'none';
  frame-ancestors 'self'; upgrade-insecure-requests
Strict-Transport-Security: max-age=31536000; includeSubDomains
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
Referrer-Policy: strict-origin-when-cross-origin
Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=()
```
- `googletagmanager` e `google-analytics` no CSP só têm efeito se o GA4 for injetado (com consentimento). Sem consentimento, nenhuma requisição sai.
- `style-src 'unsafe-inline'` é necessário para os `style` inline gerados pelo Tailwind em alguns utilitários e pelo Alpine (`x-show`); mitigado por `nonce` no `script-src`, que é o vetor real de XSS.

### Uploads
- Validação por **mime real** via `finfo`, não por extensão nem por `Content-Type` do cliente.
- Whitelist: `image/jpeg`, `image/png`, `image/webp`, `image/avif`, `video/mp4`, `video/webm`.
- Máx 6 MB por imagem, 20 MB por vídeo.
- Nome regerado com ULID; extensão derivada do mime detectado.
- Gravado em `storage/app/public` (fora da raiz web), servido por symlink — nunca upload direto em `public/`.
- `.htaccess` em `public/midia/` com `php_flag engine off` e `RemoveHandler .php .phtml .phar` — impede execução caso um arquivo malicioso passe.
- EXIF removido no processamento (evita vazar geolocalização de foto de criança).
- SVG **não** é aceito em upload (vetor de XSS). O único SVG do site é o sprite de ícones, versionado no repositório.

### Injeção e XSS
- Eloquent/Query Builder com bindings em tudo; zero SQL concatenado.
- Blade escapa por padrão (`{{ }}`). O único `{!! !!}` do projeto é o corpo de notícia/projeto/texto institucional, e **sempre** após passar por `HTMLPurifier` com a whitelist da spec 05 §5. Regra de revisão: qualquer `{!! !!}` novo precisa de justificativa.
- CSRF em todo `POST/PUT/PATCH/DELETE`, inclusive nos `fetch` dos toggles (header `X-CSRF-TOKEN`).
- Mass assignment: `$fillable` explícito em todos os models.
- Route model binding por `slug` com escopo — não expõe `id` sequencial nas URLs públicas.

### Framework fora de suporte
O Laravel 10 não recebe mais patches de segurança desde fevereiro de 2025 (decisão registrada em 00 §3.1, consequência de manter o PHP 8.1). O que compensa isso aqui:

- Nenhuma rota de registro, verificação ou reset de senha existe — a superfície de auth é um único `POST /painel/login`.
- Nenhuma dependência de terceiro roda no front-end público (fontes, ícones e scripts são locais).
- CSP com nonce, `HTMLPurifier` em todo texto rico, upload validado por mime real, sem SVG.
- Acompanhar o [Laravel Security Advisories](https://github.com/laravel/framework/security/advisories) e o `composer audit` mensalmente; uma CVE relevante no 10.x exige backport manual ou o upgrade de PHP.
- `composer audit` no pipeline de deploy, falhando o build em vulnerabilidade de severidade alta.

### Produção
- `APP_DEBUG=false`, `APP_ENV=production`.
- Credenciais de banco próprias — `root` sem senha existe só no XAMPP local.
- `.env`, `/storage`, `/vendor`, `/docs`, `.git` inacessíveis por `.htaccess` (o `DocumentRoot` aponta para `public/`, o que já resolve; a regra é redundância proposital).
- `php artisan optimize` no deploy.
- Log em `daily`, retenção 14 dias, nível `error`.
- Backup: dump do MySQL + `storage/app/public` diários, retenção 30 dias.
- Sem Telescope, sem Debugbar, sem `dd()` em produção.
- Trocar `APP_KEY` no deploy inicial.

### Checklist de go-live
- [ ] PHP 8.1+ confirmado no servidor (o projeto roda em 8.1.33 no local)
- [ ] HTTPS com redirect 301 e HSTS
- [ ] `APP_DEBUG=false`
- [ ] Senha do admin trocada (`senha_alterada_em` preenchido)
- [ ] Todos os `[PLACEHOLDER]` substituídos por dado real
- [ ] Política de Privacidade revisada por advogado
- [ ] E-mail transacional (SMTP) testado com envio real
- [ ] Backup automático ativo e restauração testada uma vez
- [ ] `robots.txt` servindo a versão de produção
- [ ] Sitemap enviado ao Search Console
