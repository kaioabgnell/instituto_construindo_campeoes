# 03 — Modelo de Dados

Banco: **MariaDB 10.4.28**, base `instituto_construindo_campeoes` (já criada e vazia).

Charset `utf8mb4`, collation **`utf8mb4_unicode_ci` declarada por tabela**. A base veio com `utf8mb4_general_ci`, que ordena `Ávila` depois de `Zebra` em `ORDER BY` — as migrations sobrescrevem isso definindo em `config/database.php`:

```php
'charset'   => 'utf8mb4',
'collation' => 'utf8mb4_unicode_ci',
```

Toda tabela criada pelo `Schema::create` herda esses valores. Não é preciso alterar a collation da base em si.

Timestamps em todas as tabelas. `SoftDeletes` onde indicado — permite "Lixeira" no painel e evita perda por clique errado.

**Notas de MariaDB 10.4** (detalhes em 00 §3.4): índice de 3072 bytes disponível, então `Schema::defaultStringLength(191)` **não** é necessário e `slug varchar(220) unique` funciona; nenhuma coluna `JSON` é usada (no MariaDB é alias de `LONGTEXT`); a busca de notícias usa `LIKE` com índice em `(status, publicado_em)`, sem `FULLTEXT`.

## 1. Diagrama de relações

```
users (1 registro)

configuracoes            chave → valor            [contato, pix, redes, seo, whatsapp]
textos_institucionais    chave → título + corpo   [missao, visao, valores, historia, doe_*]

categorias ──1:N── noticias ──1:N── imagens (polimórfica)
projetos   ──1:N── imagens
projetos   ──1:N── eventos            (evento pode pertencer a um projeto)
tipos_evento ─1:N─ eventos ──1:N── imagens
galerias   ──1:N── imagens
depoimentos
membros_equipe
numeros_impacto
banners
contatos
redirecionamentos
```

A tabela **`imagens` é polimórfica** — uma única tabela e um único componente de upload atendem galerias de notícias, projetos, eventos e da página Sobre. Evita 4 tabelas e 4 telas quase idênticas.

---

## 2. Tabelas

### `users`
Um único registro. As rotas de registro e de recuperação de senha **não existem**.

| Coluna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| name | varchar(120) | `Administrador` |
| email | varchar(160) unique | `admin@institutoconstruindocampeoes.com.br` |
| password | varchar(255) | bcrypt, cost 12 |
| senha_alterada_em | timestamp null | usado para o aviso de senha padrão |
| remember_token | varchar(100) null | |

> Semente conforme solicitado: `admin@123`. **É uma senha fraca.** Ver spec 07 §4 — o painel exibe um alerta persistente até a troca.

### `configuracoes`
| Coluna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| chave | varchar(80) unique | ex. `contato_telefone` |
| valor | text null | |
| grupo | varchar(30) | `contato · pix · redes · seo · whatsapp · mapa` |
| tipo | varchar(20) | `texto · textarea · email · tel · url · imagem` |
| rotulo | varchar(120) | label exibido no painel |
| ajuda | varchar(255) null | texto de apoio no campo |
| ordem | smallint | |

Acesso via `Configuracao::valor('contato_telefone')`, com cache `rememberForever` invalidado no `save`.

**Chaves semeadas** (todas com `[PLACEHOLDER]`):

| grupo | chave | valor semeado |
|---|---|---|
| contato | `contato_email` | `contato@institutoconstruindocampeoes.com.br` |
| contato | `contato_email_formulario` | e-mail que recebe o formulário |
| contato | `contato_telefone` | `(62) 0000-0000` |
| contato | `contato_celular` | `(62) 90000-0000` |
| contato | `contato_endereco` | `Rua Exemplo, 000 — Setor Central` |
| contato | `contato_cidade` | `Goiânia` |
| contato | `contato_uf` | `GO` |
| contato | `contato_cep` | `74000-000` |
| contato | `contato_horario` | `Segunda a sexta, 8h às 18h` |
| contato | `contato_cnpj` | `00.000.000/0001-00` |
| mapa | `mapa_embed_url` | URL do iframe do Google Maps |
| mapa | `mapa_lat` / `mapa_lng` | para o JSON-LD |
| whatsapp | `whatsapp_numero` | `5562900000000` (E.164, só dígitos) |
| whatsapp | `whatsapp_mensagem` | `Olá! Gostaria de saber mais sobre o Instituto.` |
| pix | `pix_chave` | `pix@institutoconstruindocampeoes.com.br` |
| pix | `pix_tipo` | `email` (`cpf · cnpj · email · telefone · aleatoria`) |
| pix | `pix_beneficiario` | `Instituto Construindo Campeões` |
| pix | `pix_cidade` | `GOIANIA` |
| pix | `banco_nome` / `banco_agencia` / `banco_conta` / `banco_tipo` / `banco_titular` / `banco_cnpj` | dados bancários |
| redes | `rede_instagram` `rede_facebook` `rede_youtube` `rede_linkedin` | URLs |
| seo | `seo_titulo_padrao` | `Instituto Construindo Campeões` |
| seo | `seo_descricao_padrao` | 155 caracteres |
| seo | `seo_imagem_og` | 1200×630 |
| seo | `seo_ga4_id` | vazio; só carrega após consentimento |

### `textos_institucionais`
Registros fixos, criados por seeder. O painel **edita**, não cria nem exclui.

| Coluna | Tipo |
|---|---|
| id | bigint PK |
| chave | varchar(60) unique |
| titulo | varchar(180) |
| subtitulo | varchar(255) null |
| corpo | longtext null (HTML sanitizado) |
| imagem | varchar(255) null |
| imagem_alt | varchar(180) null |
| ordem | smallint |

Chaves: `home_resumo`, `sobre_historia`, `missao`, `visao`, `valores`, `pilar_esporte`, `pilar_educacao`, `pilar_cidadania`, `pilar_transformacao`, `doe_intro`, `doe_impacto`, `doe_transparencia`, `privacidade`.

### `banners`
| Coluna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| eyebrow | varchar(60) null | ex. `Instituto Construindo Campeões` |
| titulo | varchar(160) | |
| subtitulo | varchar(300) null | |
| tipo | enum(`video`,`imagem`) | `video` só no primeiro slide |
| imagem | varchar(255) null | 1920×1080, obrigatória se `tipo=imagem` |
| imagem_alt | varchar(180) null | obrigatória se houver imagem |
| video | varchar(255) null | mp4 |
| video_webm | varchar(255) null | |
| poster | varchar(255) null | obrigatório se `tipo=video` |
| cta_rotulo | varchar(40) null | ex. `Doar agora` |
| cta_url | varchar(255) null | |
| cta2_rotulo / cta2_url | varchar null | CTA secundário |
| ordem | smallint | |
| ativo | boolean default 1 | |
| publicado_de / publicado_ate | date null | agendamento |
| timestamps | | |

Regra: só banners `ativo=1` e dentro da janela de publicação aparecem. Se nenhum estiver válido, a home cai num **banner padrão codificado** (vídeo + slogan) — a home nunca fica sem hero.

### `categorias`
`id · nome varchar(80) · slug unique · descricao null · ordem · ativo` + timestamps.
Regra de exclusão: só permitida se não houver notícia vinculada; senão o modal oferece "mover as N notícias para outra categoria".

### `noticias` — SoftDeletes
| Coluna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| categoria_id | FK → categorias, `restrictOnDelete` | |
| titulo | varchar(200) | |
| slug | varchar(220) unique, index | |
| resumo | varchar(320) | usado no card e na meta description |
| corpo | longtext | HTML sanitizado |
| imagem_capa | varchar(255) | obrigatória |
| imagem_capa_alt | varchar(180) | obrigatória |
| autor | varchar(120) null | default `Instituto Construindo Campeões` |
| publicado_em | datetime, index | agendável no futuro |
| status | enum(`rascunho`,`publicado`), index | |
| destaque | boolean default 0, index | aparece na home |
| visualizacoes | unsigned int default 0 | |
| meta_titulo | varchar(70) null | fallback: `titulo` |
| meta_descricao | varchar(160) null | fallback: `resumo` |

Índice composto `(status, publicado_em)` — usado em toda listagem pública.
Escopo público: `status = publicado AND publicado_em <= now()`.

### `projetos` — SoftDeletes
| Coluna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| titulo | varchar(200) | |
| slug | varchar(220) unique | |
| resumo | varchar(320) | |
| corpo | longtext | |
| pilar | enum(`esporte`,`educacao`,`cidadania`,`transformacao`), index | define ícone, grau e cor |
| imagem_capa | varchar(255) | |
| imagem_capa_alt | varchar(180) | |
| local | varchar(160) null | ex. `Setor Norte Ferroviário, Goiânia` |
| publico_alvo | varchar(160) null | ex. `Crianças de 7 a 14 anos` |
| beneficiados | unsigned int null | nº atendidos |
| periodo_inicio | date null | |
| periodo_fim | date null | nulo = em andamento |
| parceiros | text null | um por linha |
| status | enum(`ativo`,`concluido`), index | |
| destaque | boolean default 0 | |
| ordem | smallint default 0 | |
| meta_titulo / meta_descricao | | |

### `tipos_evento`
`id · nome varchar(80) · slug unique · icone varchar(40) · ordem · ativo`.
Semeado: `Competição · Festival · Oficina · Formação · Evento Cultural · Ação Social`.

### `eventos` — SoftDeletes
| Coluna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| tipo_evento_id | FK → tipos_evento, nullable | |
| projeto_id | FK → projetos, nullable, `nullOnDelete` | vincula à página do projeto |
| titulo | varchar(200) | |
| slug | varchar(220) unique | |
| resumo | varchar(320) | |
| corpo | longtext null | |
| imagem_capa | varchar(255) null | |
| imagem_capa_alt | varchar(180) null | |
| data_inicio | datetime, index | |
| data_fim | datetime null | |
| dia_inteiro | boolean default 0 | esconde a hora na exibição |
| local_nome | varchar(160) | ex. `Ginásio Rio Vermelho` |
| local_endereco | varchar(255) null | |
| cidade | varchar(80) | |
| uf | char(2) default `GO` | |
| inscricao_url | varchar(255) null | vira botão "Inscreva-se" |
| gratuito | boolean default 1 | |
| destaque | boolean default 0 | |
| publicado | boolean default 1 | |

**`status` não é coluna** — é atributo calculado: `data_fim ?? data_inicio >= now() ? 'proximo' : 'realizado'`. Não existe estado a sincronizar manualmente.

### `imagens` — polimórfica
| Coluna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| imageable_type | varchar(120) | `App\Models\Noticia` etc. |
| imageable_id | bigint | |
| caminho | varchar(255) | original |
| alt | varchar(180) | obrigatório |
| legenda | varchar(255) null | exibida no lightbox |
| largura / altura | unsigned smallint | evita CLS |
| ordem | smallint default 0 | |
| timestamps | | |

Índice `(imageable_type, imageable_id, ordem)`.
As variantes (`-400.webp`, `-800.webp`, `-1200.avif`, …) não vão para o banco — derivam do `caminho` por convenção. Ver spec 06 §3.

### `galerias`
`id · titulo varchar(160) · slug unique · descricao null · contexto enum(sobre, geral) · ordem · ativo` + timestamps + `hasMany(Imagem)`.
Usada pela página Sobre Nós (requisito "upload e organização de galerias de fotos").

### `depoimentos`
`id · nome varchar(120) · papel varchar(120)` (ex. `Mãe de atleta`) `· cidade varchar(80) null · texto varchar(600) · foto varchar(255) null · foto_alt null · ordem · ativo` + timestamps.

### `membros_equipe`
| Coluna | Tipo |
|---|---|
| id | bigint PK |
| nome | varchar(140) |
| cargo | varchar(140) |
| tipo | enum(`diretoria`,`equipe`,`conselho`), index |
| bio | text null |
| foto | varchar(255) null |
| foto_alt | varchar(180) null |
| instagram / linkedin | varchar(255) null |
| ordem | smallint |
| ativo | boolean default 1 |

### `numeros_impacto`
`id · valor unsigned int · prefixo varchar(6) null` (ex. `+`) `· sufixo varchar(12) null` (ex. `mil`, `%`) `· rotulo varchar(80)` (ex. `Crianças atendidas`) `· icone varchar(40)` (nome no sprite) `· ordem · ativo`.
Semeado com 4 registros para a grade da home.

### `contatos`
| Coluna | Tipo | Notas |
|---|---|---|
| id | bigint PK | |
| nome | varchar(140) | |
| email | varchar(160) | |
| telefone | varchar(24) null | |
| assunto | varchar(160) | |
| mensagem | text | |
| consentimento | boolean | aceite LGPD, obrigatório |
| ip | varchar(45) | IPv6-safe |
| user_agent | varchar(255) null | |
| origem | varchar(60) default `formulario-contato` | |
| lido | boolean default 0, index | |
| respondido | boolean default 0 | |
| notas_internas | text null | anotação da equipe |
| created_at | timestamp, index | |

**Sem `updated_at` no sentido de edição de conteúdo** — a mensagem do usuário é imutável; só `lido`, `respondido` e `notas_internas` mudam.

### `redirecionamentos`
`id · de varchar(255) unique · para varchar(255) · codigo smallint default 301 · hits unsigned int default 0` + timestamps.

---

## 3. Seeders

| Seeder | Conteúdo |
|---|---|
| `UsuarioAdminSeeder` | O único usuário |
| `ConfiguracaoSeeder` | ~34 chaves com placeholders |
| `TextoInstitucionalSeeder` | 13 blocos com os textos da spec 08 |
| `CategoriaSeeder` | `Institucional · Esporte · Educação · Cidadania · Eventos · Parcerias` |
| `TipoEventoSeeder` | 6 tipos |
| `NumeroImpactoSeeder` | 4 números |
| `ConteudoDemoSeeder` | 8 notícias, 6 projetos (um por pilar + 2), 8 eventos (5 próximos, 3 realizados), 5 depoimentos, 8 membros (3 diretoria + 5 equipe), 2 galerias com 6 imagens cada, 3 banners |

O `ConteudoDemoSeeder` usa as 4 fotos de `docs/imgs/` copiadas para `storage/app/public/demo/` com as variantes já geradas — o site nasce com aparência de site pronto, não com placeholders cinzas.

Comando único de bootstrap (a base já existe e está vazia — `migrate:fresh` apenas garante idempotência ao repetir):
```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan midia:otimizar
```

---

## 4. Convenções dos Models

- Nomes e colunas em **português**; classes em `PascalCase` no singular.
- `$fillable` explícito em todos — nunca `$guarded = []`.
- Casts declarados: `datetime`, `boolean`, `integer`, e `enum` para `pilar`, `status`, `tipo`.
- Scopes: `scopePublicado`, `scopeAtivo`, `scopeDestaque`, `scopeOrdenado`, `scopeProximos`, `scopeRealizados`.
- Slug gerado no `saving` via trait `TemSlug`.
- Accessors: `Evento::status`, `Evento::periodoFormatado`, `Projeto::pilarRotulo`, `Projeto::pilarIcone`, `Projeto::pilarGrau`.
- Datas exibidas sempre por helper que usa `IntlDateFormatter` com locale `pt_BR` — nunca `date('d/m/Y')` na view.
- Números formatados por `NumberFormatter` (`pt_BR`) — nunca `number_format` com separadores fixos.
- Eager loading obrigatório nas listagens (`with('categoria')`, `with('imagens')`) para não gerar N+1.
