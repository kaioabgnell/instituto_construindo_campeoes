# 05 — Painel Administrativo

Prefixo `/painel`. Usuário único. Interface 100% em Archivo (sem serifada — é ferramenta, não publicação). Tabelas em Tailwind conforme pedido.

## 1. Login — `/painel/login`

```
┌──────────────────────────────────────────┐
│         [logo quadrada 96px]             │
│         PAINEL ADMINISTRATIVO            │
│                                          │
│  E-mail                                  │
│  [_____________________________]         │
│  Senha                                   │
│  [_____________________] [👁]            │
│  ☐ Manter conectado                      │
│                                          │
│  [        Entrar no painel        ]      │
│                                          │
│  ← Voltar ao site                        │
└──────────────────────────────────────────┘
```

- Tela cheia, fundo `azul-faixa` com a `.faixa` em `ouro` atravessando o topo do card. Card branco 420 px, raio 4 px.
- `autocomplete="email"` / `autocomplete="current-password"`; `spellcheck="false"` no e-mail; `autofocus` no e-mail (desktop apenas — `md:` guard).
- Botão mostrar/ocultar senha: `<button type="button">` com `aria-label` alternando e `aria-pressed`.
- Erro genérico único: **"E-mail ou senha incorretos."** Nunca revelar qual dos dois falhou.
- `throttle:5,1` por IP+e-mail. Ao estourar: "Muitas tentativas. Tente novamente em 60 segundos." com contador regressivo.
- Sem "Esqueci minha senha", sem "Criar conta" — as rotas não existem.
- `noindex, nofollow` na meta e `Disallow: /painel` no robots.

**Credenciais semeadas** (conforme solicitado):
```
E-mail: admin@institutoconstruindocampeoes.com.br
Senha:  admin@123
```

> ⚠️ `admin@123` tem 9 caracteres e é um padrão comum em listas de senhas. Como o painel controla todo o conteúdo público do site, isso é um risco real em produção. A senha é semeada exatamente como pedido, e o painel adiciona duas mitigações que **não** alteram o comportamento solicitado: (a) um alerta fixo no topo de todas as telas enquanto `senha_alterada_em` for nulo, com link para trocar; (b) a tela `/painel/conta` para a troca. Recomendação registrada: trocar antes de publicar. Ver spec 07 §4.

## 2. Autenticação

Escrita à mão — Breeze/Jetstream trariam registro, verificação de e-mail, reset e times, tudo inútil aqui e tudo superfície de ataque a mais.

- `Auth::attempt()` com guard `web`, driver `session`.
- `$request->session()->regenerate()` após sucesso (previne fixation).
- Middleware `AdminAutenticado`: sem sessão → redireciona para `painel.login` com `intended`.
- Middleware `convidado` nas rotas de login.
- Sessão: `SESSION_LIFETIME=240`, `SESSION_SECURE_COOKIE=true` (prod), `SESSION_SAME_SITE=lax`, `SESSION_HTTP_ONLY=true`.
- Logout é `POST` com CSRF — nunca `GET`.
- Aviso de expiração: aos 230 min, modal "Sua sessão expira em 10 minutos" com botão "Continuar conectado" (ping em `/painel`).

## 3. Layout do painel

```
┌────────────────┬─────────────────────────────────────────────────────┐
│ [logo] PAINEL  │  Notícias                          [+ Nova notícia]│
│                │  Painel › Notícias                                  │
│ ▸ Dashboard    ├─────────────────────────────────────────────────────┤
│                │  [🔍 Buscar…] [Categoria ▾] [Status ▾]   24 registros│
│ CONTEÚDO       │ ┌─────────────────────────────────────────────────┐ │
│ ▸ Banners      │ │ □ │IMG│ Título        │Categ.│Status │Data │ ⋯  │ │
│ ▸ Notícias     │ ├─────────────────────────────────────────────────┤ │
│ ▸ Categorias   │ │ □ │▨ │ Festival de…  │Esporte│●Publi│12/08│✎ 🗑│ │
│ ▸ Projetos     │ └─────────────────────────────────────────────────┘ │
│ ▸ Eventos      │                       ‹ 1 2 3 ›                     │
│ ▸ Galerias     │                                                     │
│                │                                                     │
│ INSTITUCIONAL  │                                                     │
│ ▸ Textos       │                                                     │
│ ▸ Equipe       │                                                     │
│ ▸ Depoimentos  │                                                     │
│ ▸ Números      │                                                     │
│                │                                                     │
│ GESTÃO         │                                                     │
│ ▸ Contatos ⑶   │                                                     │
│ ▸ Configurações│                                                     │
│ ─────────────  │                                                     │
│ ▸ Minha conta  │                                                     │
│ ▸ Ver o site ↗ │                                                     │
│ ▸ Sair         │                                                     │
└────────────────┴─────────────────────────────────────────────────────┘
```

- Sidebar 260 px fixa, fundo `azul-faixa`, item ativo com fundo `rgb(255 255 255 / .10)` + barra `ouro` de 3 px à esquerda + `aria-current="page"`.
- Grupos com rótulo em eyebrow `rgb(255 255 255 / .45)`.
- Badge de não lidos em "Contatos" (`ouro`, `tabular-nums`), com `.sr-only` "3 mensagens não lidas".
- Mobile (<1024 px): sidebar vira drawer com hambúrguer no topbar.
- Área de conteúdo: fundo `giz`, cards brancos.
- Flash de sucesso/erro no topo da área de conteúdo, `role="status"` / `role="alert"`, auto-dispensa em 6 s com botão de fechar. Nunca auto-dispensa mensagem de erro.

### Dashboard — `/painel`
6 cartões de métrica (`painel.cartao-metrica`): Notícias publicadas · Projetos ativos · Próximos eventos · Mensagens não lidas · Banners ativos · Membros da equipe. Cada um com ícone, número `tabular-nums` e link para o módulo.
Abaixo: "Últimas 5 mensagens de contato" (tabela compacta) e "Próximos 5 eventos".
Alerta de senha padrão, se aplicável.

## 4. Tabela padrão (`painel.tabela`)

Classes Tailwind, sem biblioteca de datatable.

```html
<div class="overflow-x-auto rounded border border-linha bg-white">
  <table class="min-w-full divide-y divide-linha text-sm">
    <thead class="bg-giz">
      <tr>
        <th scope="col" class="px-4 py-3 text-left font-semibold uppercase
                               tracking-wider text-[11px] text-fumaca">…</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-linha">
      <tr class="transition-colors duration-150 hover:bg-giz/60">
        <td class="px-4 py-3 align-middle">…</td>
      </tr>
    </tbody>
  </table>
</div>
```

**Requisitos de toda tabela**
- `<th scope="col">` em todo cabeçalho; `<caption class="sr-only">` descrevendo a tabela.
- Ordenação clicável nas colunas relevantes: o `<th>` contém um `<a>` que troca `?ordenar=coluna&dir=asc|desc`, com `aria-sort` correto e ícone `fa-chevron-down` rotacionado.
- Coluna de miniatura: 48×48 px, `object-cover`, raio 4 px, com `alt` real. Sem imagem → bloco `giz` com ícone `fa-image`.
- Colunas de texto longo: `max-w-xs truncate` + `title` completo.
- Status como chip colorido, **nunca só cor** — sempre com texto (`● Publicado`, `○ Rascunho`).
- Booleanos (`ativo`, `destaque`) como toggle que faz `PATCH …/alternar` via `fetch` com CSRF, `aria-pressed`, e reverte visualmente em caso de erro.
- Datas por `IntlDateFormatter`, alinhadas à direita, `tabular-nums`.
- Coluna de ações à direita: `Editar` (`fa-pen-to-square`) e `Excluir` (`fa-trash`), botões só-ícone 36 px com `aria-label` incluindo o nome do registro (`aria-label="Excluir notícia Festival de Jiu-Jitsu"`).
- Seleção múltipla com checkbox no header (`aria-label="Selecionar todos"`) → barra de ações em massa flutuante: "3 selecionados · Publicar · Despublicar · Excluir".
- Reordenação por arrastar onde há `ordem`: alça `fa-bars` na primeira coluna, `SortableJS`… **não** — sem dependência extra: usar dois botões `↑`/`↓` por linha (`aria-label="Mover para cima"`), que é acessível por teclado por natureza e cobre o caso real (listas de 4–20 itens). Grava via `POST …/reordenar`.
- Busca: `<form method="GET">`, debounce de 350 ms no submit automático, estado na URL.
- Paginação: 20 por página, `withQueryString()`, "Mostrando 1–20 de 47".
- Listas com mais de 50 linhas visíveis recebem `content-visibility: auto` nas `<tr>`.
- **Estado vazio** obrigatório: ícone, "Nenhuma notícia cadastrada.", botão "+ Nova notícia".

## 5. Formulários de criar/editar

Layout de duas colunas: 8/12 para o conteúdo principal, 4/12 para uma coluna lateral **sticky** com publicação, capa e SEO.

```
┌── Conteúdo (8) ────────────────┐ ┌── Publicação (4, sticky) ──┐
│ Título*      [_____________]   │ │ Status   [Publicado ▾]     │
│ URL          projeto-x  [🔒]   │ │ Data     [12/08/2026 14:30]│
│ Resumo*      [_____________]   │ │ ☐ Destaque na home         │
│              0/320             │ │ ─────────────────────────  │
│ Corpo*       ┌───────────────┐ │ │ IMAGEM DE CAPA*            │
│              │ editor rico   │ │ │ [ dropzone / preview ]     │
│              └───────────────┘ │ │ Texto alternativo*         │
│                                │ │ [_____________________]    │
│ GALERIA                        │ │ ─────────────────────────  │
│ [+ Adicionar imagens]          │ │ SEO                        │
│ ▨ ▨ ▨ ▨  (arrastar/↑↓)         │ │ Meta título   0/70         │
│                                │ │ Meta descrição 0/160       │
└────────────────────────────────┘ └────────────────────────────┘
        [ Cancelar ]  [ Salvar e continuar ]  [ Salvar ]
```

**Regras**
- `*` marca obrigatório e o `<label>` traz `<span aria-hidden="true">*</span>` + `.sr-only` "(obrigatório)".
- Erros inline abaixo do campo; sumário no topo ("3 campos precisam de atenção") com links de âncora; foco no primeiro erro.
- Contadores de caractere com `aria-live="polite"` e mudança de cor ao passar de 90%.
- Botão de salvar habilitado até a requisição iniciar; então spinner + "Salvando…".
- `beforeunload` se o formulário estiver sujo.
- "Salvar e continuar" permanece na tela; "Salvar" volta para a listagem com flash.
- Campo de URL travado após a primeira publicação, com o fluxo de redirecionamento da spec 02 §5.
- **Pré-visualizar**: botão que abre a rota pública com `?preview={token}` numa nova aba — funciona para rascunhos, validando um token assinado (`URL::temporarySignedRoute`, 30 min).

**Editor de texto rico** — `resources/js/painel.js`.
Escolha: **nenhuma dependência pesada.** Um editor mínimo sobre `contenteditable` traz mais bug do que valor; TinyMCE/CKEditor pesam 300 KB+ e exigem licença/CDN. Adotar **EasyMDE** (Markdown, 60 KB gz, sem dependências) com barra de: negrito, itálico, h2, h3, lista, link, citação, imagem (abre o seletor de mídia) e pré-visualização. O Markdown é convertido no servidor (`league/commonmark`) e **sanitizado** com `HTMLPurifier`, com whitelist: `p a[href|title] strong em ul ol li h2 h3 h4 blockquote br img[src|alt|width|height] figure figcaption`. Nada de `<script>`, `<iframe>`, `style` inline ou `on*`.
Corpo salvo como Markdown em `corpo`; o HTML renderizado é cacheado por registro e invalidado no `save`.

## 6. Upload de imagens

- `painel.upload-imagem` (única) e `painel.upload-galeria` (múltipla).
- Aceita `jpg jpeg png webp avif`, máx **6 MB** por arquivo, máx 20 por lote.
- Validação server-side por **mime real** (`finfo`), não pela extensão. Dimensão mínima por contexto (capa ≥1200 px de largura; banner ≥1920).
- Nome de arquivo regerado: `{slug-do-registro}-{ulid}.{ext}`. Nunca o nome original.
- Gravado em `storage/app/public/{modulo}/{ano}/{mes}/`.
- `ProcessadorDeImagem` gera as variantes no `store` (spec 06 §3). Em lote grande, via `queue`.
- Preview imediato com `URL.createObjectURL`; barra de progresso real (`XMLHttpRequest.upload.onprogress`), `aria-live` anunciando "Enviando 3 de 8".
- Campo **`alt` obrigatório** — o form não salva sem ele. Texto de ajuda: "Descreva a imagem para quem não pode vê-la."
- `legenda` opcional (aparece no lightbox).
- Recorte: proporção sugerida por contexto (16:9 capa de notícia, 4:5 pilar, 21:9 capa de projeto, 1:1 foto de pessoa) com `cropperjs`… **não** — para evitar mais 40 KB, o recorte é feito no servidor por `fit` inteligente com `Intervention::cover()` e o painel apenas exibe as guias da proporção sobre o preview, avisando "A imagem será recortada para 16:9". Suficiente para o caso de uso.
- Excluir imagem remove o arquivo e todas as variantes do disco.
- Galeria: reordenação por `↑`/`↓`, exclusão individual com confirmação.

## 7. Módulos

| Módulo | Colunas da tabela | Campos do formulário | Notas |
|---|---|---|---|
| **Banners** | miniatura, título, tipo, ordem, janela de publicação, ativo, ações | eyebrow, título, subtítulo, tipo, imagem+alt, vídeo mp4/webm, poster, CTA 1 e 2 (rótulo+URL), ordem, ativo, publicado de/até | Campos de vídeo só aparecem com `tipo=video` (Alpine `x-show`). Aviso se nenhum banner ativo. Pré-visualização do hero em modal. |
| **Notícias** | miniatura, título, categoria, status, destaque, data, visualizações, ações | título, URL, resumo, corpo, capa+alt, categoria, autor, data de publicação, status, destaque, galeria, meta título/descrição | Filtros: busca, categoria, status. Rascunho + data futura = agendamento. |
| **Categorias** | nome, slug, nº de notícias, ordem, ativo, ações | nome, slug, descrição, ordem, ativo | Exclusão bloqueada se houver notícias; oferece migrar. |
| **Projetos** | miniatura, título, pilar, status, destaque, beneficiados, ações | título, URL, resumo, corpo, pilar, capa+alt, local, público-alvo, beneficiados, período, parceiros, status, destaque, ordem, galeria, SEO | Filtros: pilar, status. |
| **Eventos** | miniatura, título, data/hora, local, tipo, situação (calculada), publicado, ações | título, URL, resumo, corpo, tipo, projeto vinculado, capa+alt, data início/fim, dia inteiro, local, endereço, cidade, UF, URL de inscrição, gratuito, destaque, publicado, galeria | Filtros: próximos/realizados, tipo, período. Validação `data_fim >= data_inicio`. |
| **Galerias** | miniatura da 1ª imagem, título, contexto, nº de fotos, ordem, ativo, ações | título, URL, descrição, contexto, ordem, ativo + gerenciador de imagens | Atende "upload e organização de galerias — página Sobre Nós". |
| **Textos institucionais** | chave, título, atualizado em, ações (só editar) | título, subtítulo, corpo, imagem+alt | 13 registros fixos. Sem criar/excluir. Ajuda por registro dizendo onde aparece no site. |
| **Equipe** | foto, nome, cargo, tipo, ordem, ativo, ações | nome, cargo, tipo, bio, foto+alt, instagram, linkedin, ordem, ativo | Agrupada por tipo na listagem. |
| **Depoimentos** | foto, nome, papel, trecho do texto, ordem, ativo, ações | nome, papel, cidade, texto (máx 600), foto+alt, ordem, ativo | |
| **Números de impacto** | ícone, valor, rótulo, ordem, ativo, ações | valor, prefixo, sufixo, rótulo, ícone (select com preview), ordem, ativo | Seletor de ícone limitado ao inventário do sprite. |
| **Contatos** | não lido (bullet `ouro`), nome, e-mail, assunto, data, situação, ações | — (somente leitura) | Ver §8. |
| **Configurações** | — | abas por grupo | Ver §9. |

## 8. Contatos (caixa de entrada)

Requisito: *"Todos que preenchem o formulário devem estar disponíveis no painel."*

- Listagem com linha em negrito e bullet `ouro` quando `lido=0`.
- Filtros: situação (`Não lidas` / `Todas` / `Respondidas`), assunto, período.
- Busca em nome, e-mail e mensagem.
- Clicar na linha abre `/painel/contatos/{id}`: dados do remetente, mensagem em `<blockquote>` preservando quebras (`white-space: pre-wrap`), metadados técnicos (IP, navegador, data com hora) num `<details>` recolhido, e campo "Notas internas" com salvamento próprio.
- Ações: `Responder por e-mail` (`mailto:` com assunto `Re: …` pré-preenchido), `Responder no WhatsApp` (se houver telefone, abre `wa.me`), `Marcar como respondida`, `Excluir`.
- Abrir a mensagem marca `lido=1` automaticamente; há botão para marcar como não lida de novo.
- **Exportar CSV** — `;` como separador e BOM UTF-8 (abre corretamente no Excel pt-BR). Respeita os filtros ativos. Colunas: data, nome, e-mail, telefone, assunto, mensagem, consentimento, situação.
- Retenção LGPD: aviso na tela informando o prazo (spec 07 §2) e comando `contatos:limpar` para expurgo.

## 9. Configurações

Uma tela, abas horizontais (`<a>` com `?grupo=`, não `<button>` — deep-linkável):

`Contato · WhatsApp · Mapa · PIX e banco · Redes sociais · SEO`

- Campos renderizados a partir de `configuracoes.tipo` (texto, textarea, email, tel, url, imagem).
- Validação por chave: `whatsapp_numero` só dígitos, 12–13 caracteres, com ajuda "Formato: 5562900000000 (55 + DDD + número)"; `pix_chave` validada conforme `pix_tipo`; URLs de rede exigem `https://`; `seo_descricao_padrao` limitada a 160 com contador.
- **Pré-visualização ao vivo**: ao editar o PIX, o QR Code é regerado e exibido ao lado; ao editar o WhatsApp, mostra o link `wa.me` final.
- Salvar limpa o cache de configurações e regenera o QR.
- Aviso persistente listando quais campos ainda estão com `[PLACEHOLDER]`, para o cliente não publicar com dado fictício.

## 10. Exclusão

Requisito: criar, editar e **excluir** em todos os módulos.

- Nunca imediata. Modal `painel.confirmar-exclusao`: título "Excluir notícia?", corpo nomeando o registro e o que será perdido ("A notícia e suas 6 fotos serão removidas."), botões `Cancelar` (foco inicial) e `Excluir` (vermelho `erro`).
- `Esc` cancela, foco preso no modal, `overscroll-behavior: contain`.
- Módulos com `SoftDeletes` (notícias, projetos, eventos) vão para a **Lixeira** (`?lixeira=1`), com `Restaurar` e `Excluir definitivamente`. Expurgo automático após 30 dias via comando agendado.
- Módulos sem soft delete (banners, depoimentos, equipe, números, categorias, galerias, contatos) excluem de fato, e o modal deixa isso explícito: "Esta ação não pode ser desfeita."
- Exclusão remove arquivos de imagem do disco (somente no expurgo definitivo).
- Registro com dependências: bloqueado com explicação ("Esta categoria tem 12 notícias").

## 11. Acessibilidade e qualidade do painel

O painel segue as mesmas regras do site público: foco visível, alvos de 44 px, `<label>` em todo controle, `aria-label` em botão só-ícone, `aria-live` em toda atualização assíncrona, tabelas semânticas, sem `div` clicável, sem `transition: all`, sem bloqueio de paste, `prefers-reduced-motion` respeitado. `<select>` nativo recebe `background-color` e `color` explícitos (evita texto invisível no modo escuro do Windows).
