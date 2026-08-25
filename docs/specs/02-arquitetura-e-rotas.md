# 02 — Arquitetura de Informação e Rotas

## 1. Sitemap

```
/                             Home
├── /sobre-nos                Sobre Nós
├── /noticias                 Notícias (lista, busca, categorias, paginação)
│   └── /noticias/{slug}      Notícia interna
├── /projetos                 Projetos (lista + filtros)   ← item de menu "Projetos e Eventos"
│   └── /projetos/{slug}      Projeto interno + galeria
├── /eventos                  Agenda de eventos (próximos / realizados)
│   └── /eventos/{slug}       Evento interno
├── /contato                  Contato + mapa + WhatsApp
├── /doe                      Doe (PIX + dados bancários)
├── /politica-de-privacidade  LGPD
├── /robots.txt
├── /sitemap.xml
└── /painel                   Painel administrativo (noindex, bloqueado no robots)
    ├── /painel/login
    ├── /painel                     dashboard
    ├── /painel/banners
    ├── /painel/noticias
    ├── /painel/categorias
    ├── /painel/projetos
    ├── /painel/eventos
    ├── /painel/depoimentos
    ├── /painel/equipe
    ├── /painel/galerias
    ├── /painel/numeros-impacto
    ├── /painel/textos
    ├── /painel/contatos
    ├── /painel/configuracoes
    └── /painel/conta               trocar senha
```

### Decisão: Projetos e Eventos

O briefing pede uma única página "Projetos e Eventos". Duas listagens com filtros diferentes numa só URL prejudica SEO e deep-link. Solução adotada:

- **Um item de menu** — "Projetos e Eventos" → aponta para `/projetos`.
- **Duas URLs indexáveis** — `/projetos` e `/eventos`.
- No topo das duas páginas, um **alternador de abas** que é composto por dois `<a>` reais (não `<button>`), permitindo Cmd+clique e middle-clique. A aba ativa recebe `aria-current="page"`.

Assim o usuário percebe uma seção única, e Google, sitemap e compartilhamento tratam cada listagem como página própria.

---

## 2. Tabela de rotas públicas

| Método | URI | Nome | Controller@ação | Notas |
|---|---|---|---|---|
| GET | `/` | `home` | `Site\HomeController@index` | Cacheado 10 min |
| GET | `/sobre-nos` | `sobre` | `Site\SobreController@index` | |
| GET | `/noticias` | `noticias.index` | `Site\NoticiaController@index` | query: `busca`, `categoria`, `page` |
| GET | `/noticias/{noticia:slug}` | `noticias.show` | `Site\NoticiaController@show` | 404 se `status != publicado` |
| GET | `/projetos` | `projetos.index` | `Site\ProjetoController@index` | query: `pilar`, `status`, `page` |
| GET | `/projetos/{projeto:slug}` | `projetos.show` | `Site\ProjetoController@show` | |
| GET | `/eventos` | `eventos.index` | `Site\EventoController@index` | query: `quando`, `tipo`, `de`, `ate`, `page` |
| GET | `/eventos/{evento:slug}` | `eventos.show` | `Site\EventoController@show` | |
| GET | `/contato` | `contato.index` | `Site\ContatoController@index` | |
| POST | `/contato` | `contato.store` | `Site\ContatoController@store` | `throttle:5,10` |
| GET | `/doe` | `doe` | `Site\DoeController@index` | |
| GET | `/politica-de-privacidade` | `privacidade` | `Site\PaginaController@privacidade` | |
| GET | `/sitemap.xml` | `sitemap` | `Site\SitemapController@index` | `Content-Type: application/xml` |

**Estado na URL.** Todo filtro, aba, busca e página vive em query string — nada de estado só em memória. Ao aplicar filtro, `history.replaceState` mantém a URL sincronizada e a navegação com voltar/avançar funciona. Formulários de filtro são `GET` com `<noscript>` funcional.

### Filtros por página

`/noticias`
- `busca` — texto livre, casa em `titulo`, `resumo`, `corpo`
- `categoria` — slug da categoria
- 9 por página (grade 3×3)

`/projetos`
- `pilar` — `esporte | educacao | cidadania | transformacao`
- `status` — `ativo | concluido`
- 9 por página

`/eventos`
- `quando` — `proximos` (default) | `realizados` | `todos`
- `tipo` — slug do tipo de evento
- `de` / `ate` — recorte por período (`date`)
- 10 por página, ordenado por `data_inicio` ASC nos próximos e DESC nos realizados

---

## 3. Navegação

**Menu principal** (7 itens no desktop, drawer no mobile):

`Home · Sobre Nós · Projetos e Eventos · Notícias · Contato` + botão **Doar agora** (variante `primario`, sempre visível, inclusive no mobile ao lado do hambúrguer).

- Estado ativo: item da rota corrente recebe `aria-current="page"` e um `.faixa--fina` de 3 px em `ouro` embaixo.
- "Projetos e Eventos" fica ativo em `/projetos*` **e** `/eventos*`.
- Sem dropdown. A árvore é rasa de propósito.
- Skip-link `Ir para o conteúdo` como primeiro elemento focável, visível ao receber foco.
- O header sticky não pode cobrir elemento focado: todo alvo de âncora recebe `scroll-margin-top: 96px`.

**Rodapé** — 4 colunas:
1. Logo quadrada + slogan + frase curta + redes sociais
2. Navegação (mesmos itens do menu + Política de Privacidade)
3. Contato: endereço, telefone, e-mail, WhatsApp — todos vindos de `Configuracao`
4. Bloco de doação: chave PIX + botão "Doar agora"

Barra inferior: `© {ano} Instituto Construindo Campeões · CNPJ [PLACEHOLDER] · Todos os direitos reservados`.

---

## 4. Rotas do painel

Arquivo separado `routes/painel.php`, carregado com prefixo `painel`, nome `painel.` e middleware `web`.

| Método | URI | Nome | Middleware |
|---|---|---|---|
| GET | `/painel/login` | `painel.login` | `convidado` |
| POST | `/painel/login` | `painel.login.autenticar` | `convidado`, `throttle:5,1` |
| POST | `/painel/logout` | `painel.logout` | `admin` |
| GET | `/painel` | `painel.dashboard` | `admin` |
| GET | `/painel/conta` | `painel.conta` | `admin` |
| PUT | `/painel/conta/senha` | `painel.conta.senha` | `admin` |

Para cada um dos 11 módulos, o padrão resource completo:

| Método | URI | Nome |
|---|---|---|
| GET | `/painel/{modulo}` | `painel.{modulo}.index` |
| GET | `/painel/{modulo}/criar` | `painel.{modulo}.create` |
| POST | `/painel/{modulo}` | `painel.{modulo}.store` |
| GET | `/painel/{modulo}/{id}/editar` | `painel.{modulo}.edit` |
| PUT | `/painel/{modulo}/{id}` | `painel.{modulo}.update` |
| DELETE | `/painel/{modulo}/{id}` | `painel.{modulo}.destroy` |

Rotas extras:

| Método | URI | Nome | Uso |
|---|---|---|---|
| PATCH | `/painel/{modulo}/{id}/alternar` | `painel.{modulo}.alternar` | liga/desliga `ativo` ou `destaque` direto na tabela |
| POST | `/painel/{modulo}/reordenar` | `painel.{modulo}.reordenar` | recebe array de ids → grava `ordem` |
| POST | `/painel/galerias/{id}/imagens` | `painel.galerias.imagens.store` | upload múltiplo |
| DELETE | `/painel/imagens/{id}` | `painel.imagens.destroy` | remove item de galeria |
| POST | `/painel/imagens/reordenar` | `painel.imagens.reordenar` | |
| GET | `/painel/contatos/{id}` | `painel.contatos.show` | leitura da mensagem |
| PATCH | `/painel/contatos/{id}/lido` | `painel.contatos.lido` | |
| GET | `/painel/contatos/exportar` | `painel.contatos.exportar` | CSV |

Módulos com resource completo: `banners`, `noticias`, `categorias`, `projetos`, `eventos`, `depoimentos`, `equipe`, `galerias`, `numeros-impacto`, `textos` (sem create/destroy — registros fixos), `configuracoes` (só index/update), `contatos` (sem create/edit — só index/show/destroy/exportar).

---

## 5. Slugs, 404 e redirecionamentos

**Geração de slug** — a partir do título, com transliteração explícita para o português: `ç→c`, `ã/á/à/â→a`, `é/ê→e`, `í→i`, `ó/õ/ô→o`, `ú→u`. Minúsculas, hífen, sem stopwords removidas (mantém legibilidade). Colisão resolve com sufixo `-2`, `-3`.

Exemplos: `Projeto Campeões do Amanhã` → `projeto-campeoes-do-amanha`; `Educação e Cidadania na Prática` → `educacao-e-cidadania-na-pratica`.

**Slug é imutável depois de publicado.** No painel, o campo fica travado após a primeira publicação, com um botão "Alterar URL" que avisa: *"Alterar a URL quebra links já compartilhados. A URL antiga será redirecionada."* Ao alterar, grava linha em `redirecionamentos`.

**Tabela `redirecionamentos`** — `de` (path antigo), `para` (path novo), `codigo` (301). Middleware verifica antes de lançar 404.

**Página 404** — `resources/views/errors/404.blade.php`: título display "PÁGINA NÃO ENCONTRADA", frase orientando o próximo passo, campo de busca de notícias e 4 atalhos (Home, Projetos, Notícias, Doe). Sem humor, sem ilustração genérica. Também `500` e `419` (sessão expirada) com o mesmo layout.

**Regras de URL**
- Sem `.php`, sem `index`, sem `?id=`.
- Barra final removida por redirect 301 (`/noticias/` → `/noticias`).
- Força HTTPS e host canônico sem `www` em produção (301 no `.htaccess`).
- Tudo minúsculo; URI com maiúscula redireciona 301 para a versão minúscula.
