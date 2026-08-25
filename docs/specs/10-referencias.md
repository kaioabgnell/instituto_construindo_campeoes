# 10 — Referências

## 1. Padrões observados em sites institucionais de terceiro setor

Levantamento em compilações de referência de 2026 (fontes ao final). O que se repete nos sites que convertem:

| Padrão | Aplicação neste projeto |
|---|---|
| Hero com vídeo de campanha, criando conexão emocional imediata | Spec 04 §2.1 — vídeo golden hour, injetado após o `load` |
| CTA de doação em alto contraste na navegação, visível em toda página e em todo dispositivo | "Doar agora" em `ouro` sobre `azul-faixa`, no header e no rodapé |
| Um número de impacto acima da dobra, não uma parede de estatísticas | A régua de pilares no hero; os 4 números vêm depois, em seção própria |
| Pedido de doação antes do texto institucional | Spec 04 §2.3 — faixa de doação imediatamente abaixo do hero |
| Relato de impacto com métrica clara para dar confiança ao doador | Spec 04 §7 — "para onde vai sua doação" com percentuais |
| Prova social por depoimento de beneficiário, não de celebridade | Depoimentos de mãe de atleta, ex-aluno monitor, professora |
| Fotografia real da comunidade atendida, sem ilustração vetorial | As 4 fotos como painéis de pilar |

**O que estes sites erram e aqui não se repete:** carrossel de 8 slides que ninguém vê além do primeiro; vídeo de 20 MB carregado no primeiro paint; "Saiba mais" como texto de botão; grade de logos de parceiros sem contexto; contador de doações falso; pop-up de newsletter no `load`.

## 2. Institutos brasileiros de esporte social consultados

Referências de escopo e vocabulário (não de layout):

- [Instituto Esporte & Educação](https://transforma.fbb.org.br/perfil/instituicao/instituto-esporte-educacao) — estrutura de projeto socioesportivo, linguagem de esporte educacional
- [Instituto Esportivo Social](https://institutoesportivosocial.org.br/) — recorte de faixa etária e de inclusão
- [Instituto Cades](https://institutocades.org.br/) — cidadania por esporte, educação e cultura em comunidade de alta vulnerabilidade; é o instituto de posicionamento mais próximo
- [Instituto Esporte Mais](https://www.esportemais.org/) — combinação de educação, cultura e esporte
- [Instituto Plataforma Brasil](https://ittbrasil.org.br/) — projetos educativos, esportivos e culturais para transformação social
- [10 ONGs de esporte para se inspirar — Bússola Social](https://blog.bussolasocial.com.br/debates-e-tendencias/10-ongs-de-esporte-para-se-inspirar)
- [Lista de organizações de impacto por esporte — Observatório do 3º Setor](https://observatorio3setor.org.br/lista-organizacoes-que-promovem-impacto-social-por-meio-do-esporte/)

## 3. Componentes: MCPs instaladas

Instaladas neste projeto (escopo local, em `~/.claude.json`):

| MCP | Comando | Uso |
|---|---|---|
| `shadcn` | `npx -y @jpisnice/shadcn-ui-mcp-server` | Estrutura, variantes e estados de botão, input, select, tabs, dialog, dropdown, badge, table, pagination — portados para Blade |
| `magic` (21st.dev) | `npx -y @21st-dev/magic@latest API_KEY=…` | Blocos modernos: hero com vídeo de fundo, alternador de abas, carrossel de depoimentos, painéis com reveal ao rolar |

> As duas conectaram (`claude mcp list` → ✔ Connected), mas os *tools* só ficam disponíveis a partir do próximo início de sessão. A consulta acontece na Fase 2 (spec 09).

**Como usar sem trazer React para o projeto:** pedir o componente à MCP, extrair o markup e as classes Tailwind, e reescrever o comportamento em Alpine — `x-data` no lugar de `useState`, `x-show`/`x-transition` no lugar de renderização condicional, `x-on` no lugar de handlers. Os tokens de cor do shadcn (`bg-primary`, `text-muted-foreground`) são mapeados para os tokens da spec 01 §2.

**Busca no 21st.dev** deve ser feita com termos de site institucional, não de dashboard: `institutional hero video background`, `nonprofit stats section`, `testimonial carousel minimal`, `image panel grid hover reveal`, `sticky tabs filter`.

## 4. Skill de revisão instalada

`.claude/skills/web-design-guidelines/SKILL.md` — porta da [Vercel Web Interface Guidelines](https://github.com/vercel-labs/web-interface-guidelines). Roda sobre as views na Fase 6.8 e verifica: `aria-label` em botão só-ícone, `<label>` em todo controle, foco visível, `prefers-reduced-motion`, `transition: all`, imagem sem dimensão, `<div>` clicável, formato de data fixo, bloqueio de paste, `user-scalable=no`, e a tipografia (`…` vs `...`, aspas curvas, `tabular-nums`).

As regras dessa fonte já estão incorporadas ao longo das specs 04 e 05 — a revisão da Fase 6 é conferência, não descoberta.

## 5. Documentação técnica

- [Laravel 10 — Documentação](https://laravel.com/docs/10.x) · [Status de versões](https://endoflife.date/laravel) · [Security Advisories](https://github.com/laravel/framework/security/advisories)
- [MariaDB 10.4 — Notas](https://mariadb.com/kb/en/changes-improvements-in-mariadb-104/)
- [Tailwind CSS v4](https://tailwindcss.com/docs) · [Alpine.js](https://alpinejs.dev/)
- [Manual do BR Code — Banco Central](https://www.bcb.gov.br/estabilidadefinanceira/pix) (payload EMV do PIX estático)
- [Schema.org NGO](https://schema.org/NGO) · [Event](https://schema.org/Event) · [NewsArticle](https://schema.org/NewsArticle)
- [LGPD — Lei 13.709/2018](https://www.planalto.gov.br/ccivil_03/_ato2015-2018/2018/lei/l13709.htm)
- [WCAG 2.2 — 2.2.2 Pausar, Parar, Ocultar](https://www.w3.org/WAI/WCAG22/Understanding/pause-stop-hide.html) (justifica o botão de pausa do vídeo do hero)
- [web.dev — Core Web Vitals](https://web.dev/vitals/)

## 6. Fontes das compilações de referência

- [23 Best Nonprofit Website Designs — ImageX](https://imagexmedia.com/blog/best-nonprofit-website-designs-drive-impact)
- [35+ Best Nonprofit Websites for 2026 — Kanopi](https://kanopi.com/blog/best-nonprofit-websites/)
- [The Best Nonprofit Websites in 2026 — WANDR](https://www.wandr.studio/blog/best-nonprofit-websites-in-2026)
- [Nonprofit Web Design Guide — Big Sea](https://bigsea.co/articles/nonprofit-web-design-guide/)
- [22 Best Nonprofit & NGO Website Examples — Colorlib](https://colorlib.com/wp/nonprofit-websites/)
