<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Categoria;
use App\Models\Depoimento;
use App\Models\Evento;
use App\Models\Galeria;
use App\Models\Imagem;
use App\Models\MembroEquipe;
use App\Models\Noticia;
use App\Models\Projeto;
use App\Models\TipoEvento;
use App\Services\ProcessadorDeImagem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ConteudoDemoSeeder extends Seeder
{
    protected ProcessadorDeImagem $processador;

    protected array $fotosPorPilar = [
        'esporte' => 'pexels-nguyendesigner-36871480.jpg',
        'educacao' => 'pexels-tobitnazar-3087286.jpg',
        'cidadania' => 'pexels-samuel-willian-1842480979-28969757.jpg',
        'transformacao' => 'pexels-tosin-olowoleni-2148141635-30043532.jpg',
    ];

    public function run(): void
    {
        $this->processador = new ProcessadorDeImagem;

        $this->banners();
        $this->noticias();
        $this->projetos();
        $this->eventos();
        $this->depoimentos();
        $this->equipe();
        $this->galerias();
    }

    protected function fotoOrigem(string $pilar): ?string
    {
        $arquivo = base_path('docs/imgs/'.$this->fotosPorPilar[$pilar]);

        return File::exists($arquivo) ? $arquivo : null;
    }

    protected function processarCapa(string $pilar, string $diretorio, string $nomeBase, string $contexto = 'capa'): ?array
    {
        $origem = $this->fotoOrigem($pilar);

        if (! $origem) {
            return null;
        }

        return $this->processador->processar($origem, $diretorio, $nomeBase, $contexto);
    }

    protected function banners(): void
    {
        if (Banner::count() > 0) {
            return;
        }

        $capa = $this->processarCapa('transformacao', 'banners/2026/08', 'hero-principal', 'capa');

        Banner::create([
            'eyebrow' => 'INSTITUTO CONSTRUINDO CAMPEÕES',
            'titulo' => 'OPORTUNIDADES QUE TRANSFORMAM VIDAS',
            'subtitulo' => 'Esporte, educação e cidadania para crianças e jovens em todo o Estado de Goiás.',
            'tipo' => 'video',
            'imagem' => $capa['caminho'] ?? null,
            'imagem_alt' => 'Crianças sorrindo em atividade do Instituto Construindo Campeões',
            'poster' => 'estaticos/img/hero-poster.jpg',
            'video' => 'estaticos/video/home-hero.mp4',
            'video_webm' => 'estaticos/video/home-hero.webm',
            'cta_rotulo' => 'Doar agora',
            'cta_url' => '/doe',
            'cta2_rotulo' => 'Conheça os projetos',
            'cta2_url' => '/projetos',
            'ordem' => 0,
            'ativo' => true,
        ]);
    }

    protected function noticias(): void
    {
        if (Noticia::count() > 0) {
            return;
        }

        $institucional = Categoria::where('slug', 'institucional')->first();
        $esporte = Categoria::where('slug', 'esporte')->first();
        $educacao = Categoria::where('slug', 'educacao')->first();
        $cidadania = Categoria::where('slug', 'cidadania')->first();
        $eventosCategoria = Categoria::where('slug', 'eventos')->first();
        $parcerias = Categoria::where('slug', 'parcerias')->first();

        $itens = [
            ['Instituto abre 120 novas vagas para iniciação esportiva em Goiânia', $esporte, 'esporte', -2],
            ['Projeto Campeões do Amanhã encerra o semestre com 40 graduações', $esporte, 'esporte', -5],
            ['Parceria com escola municipal amplia reforço escolar para 80 crianças', $educacao, 'educacao', -9],
            ['Equipe de jiu-jitsu do Instituto conquista cinco medalhas em Anápolis', $esporte, 'esporte', -14],
            ['Oficina de leitura chega ao Setor Norte Ferroviário', $educacao, 'educacao', -20],
            ['Instituto participa de audiência pública sobre esporte educacional em Goiás', $institucional, 'cidadania', -27],
            ['Mutirão de doações arrecada 200 kimonos para novos alunos', $cidadania, 'cidadania', -35],
            ['Balanço de 2026: 1.200 crianças atendidas em 8 municípios goianos', $institucional, 'transformacao', -44],
        ];

        foreach ($itens as $indice => [$titulo, $categoria, $pilar, $diasAtras]) {
            $diretorio = 'noticias/2026/08';
            $nomeBase = Str::slug($titulo).'-'.Str::random(6);
            $capa = $this->processarCapa($pilar, $diretorio, $nomeBase, 'capa');

            Noticia::create([
                'categoria_id' => $categoria?->id ?? $institucional->id,
                'titulo' => $titulo,
                'resumo' => Str::limit(strip_tags($titulo), 150, '.').' Uma iniciativa do Instituto Construindo Campeões em Goiás.',
                'corpo' => "<p>{$titulo}. Esta é uma notícia de demonstração gerada automaticamente para compor o site — o conteúdo real será inserido pela equipe do Instituto por meio do painel administrativo.</p><p>O Instituto Construindo Campeões segue ampliando seu alcance no Estado de Goiás, com projetos que unem esporte, educação, cidadania e transformação social.</p>",
                'imagem_capa' => $capa['caminho'] ?? 'noticias/placeholder.jpg',
                'imagem_capa_alt' => "Foto ilustrativa: {$titulo}",
                'autor' => 'Instituto Construindo Campeões',
                'publicado_em' => now()->addDays($diasAtras),
                'status' => 'publicado',
                'destaque' => $indice < 3,
            ]);
        }
    }

    protected function projetos(): void
    {
        if (Projeto::count() > 0) {
            return;
        }

        $itens = [
            ['Campeões do Amanhã', 'esporte', 'ativo', true],
            ['Escola no Tatame', 'educacao', 'ativo', true],
            ['Cidadania em Movimento', 'cidadania', 'ativo', true],
            ['Trilhas do Cerrado', 'transformacao', 'ativo', false],
            ['Verão Esportivo Goiás', 'esporte', 'concluido', false],
            ['Leitura em Jogo', 'educacao', 'concluido', false],
        ];

        foreach ($itens as $ordem => [$titulo, $pilar, $status, $destaque]) {
            $diretorio = 'projetos/2026/08';
            $nomeBase = Str::slug($titulo).'-'.Str::random(6);
            $capa = $this->processarCapa($pilar, $diretorio, $nomeBase, 'projeto');

            $projeto = Projeto::create([
                'titulo' => $titulo,
                'resumo' => "Projeto de {$pilar} do Instituto Construindo Campeões, com atuação direta em comunidades goianas.",
                'corpo' => "<p>O projeto {$titulo} integra a atuação do Instituto Construindo Campeões no pilar de ".config("instituto.pilares_rotulo.{$pilar}").", oferecendo atividades estruturadas, acompanhamento pedagógico e acompanhamento de resultados.</p><p>Conteúdo de demonstração — substituir pela descrição real do projeto no painel administrativo.</p>",
                'pilar' => $pilar,
                'imagem_capa' => $capa['caminho'] ?? 'projetos/placeholder.jpg',
                'imagem_capa_alt' => "Foto do projeto {$titulo}",
                'local' => 'Goiânia/GO',
                'publico_alvo' => 'Crianças e jovens de 7 a 17 anos',
                'beneficiados' => rand(60, 320),
                'periodo_inicio' => now()->subYears(2),
                'periodo_fim' => $status === 'concluido' ? now()->subMonths(3) : null,
                'parceiros' => "Secretaria Municipal de Esporte\nEscola Parceira",
                'status' => $status,
                'destaque' => $destaque,
                'ordem' => $ordem,
            ]);

            if ($capa) {
                Imagem::create([
                    'imageable_type' => Projeto::class,
                    'imageable_id' => $projeto->id,
                    'caminho' => $capa['caminho'],
                    'alt' => "Foto do projeto {$titulo}",
                    'largura' => $capa['largura'],
                    'altura' => $capa['altura'],
                    'ordem' => 0,
                ]);
            }
        }
    }

    protected function eventos(): void
    {
        if (Evento::count() > 0) {
            return;
        }

        $competicao = TipoEvento::where('slug', 'competicao')->first();
        $festival = TipoEvento::where('slug', 'festival')->first();
        $oficina = TipoEvento::where('slug', 'oficina')->first();
        $formacao = TipoEvento::where('slug', 'formacao')->first();
        $culturalTipo = TipoEvento::where('slug', 'evento-cultural')->first();
        $acaoSocial = TipoEvento::where('slug', 'acao-social')->first();

        $itens = [
            ['Festival de Jiu-Jitsu Infantil', $festival, 12],
            ['Copa Construindo Campeões', $competicao, 26],
            ['Oficina para Famílias', $oficina, 40],
            ['Formação de Monitores', $formacao, 55],
            ['Mostra Cultural Goiana', $culturalTipo, 70],
            ['Torneio de Encerramento 2025', $competicao, -60],
            ['Ação Social no Dia das Crianças', $acaoSocial, -120],
            ['Seminário de Esporte Educacional', $formacao, -200],
        ];

        foreach ($itens as [$titulo, $tipo, $diasRelativos]) {
            $dataInicio = now()->addDays($diasRelativos)->setTime(14, 0);

            Evento::create([
                'tipo_evento_id' => $tipo?->id,
                'titulo' => $titulo,
                'resumo' => "Evento do Instituto Construindo Campeões — {$titulo}.",
                'corpo' => "<p>Conteúdo de demonstração para o evento {$titulo}. Substituir pela descrição real no painel administrativo.</p>",
                'data_inicio' => $dataInicio,
                'data_fim' => $dataInicio->copy()->addHours(4),
                'local_nome' => 'Ginásio Rio Vermelho',
                'local_endereco' => 'Av. Exemplo, s/n — Goiânia/GO',
                'cidade' => 'Goiânia',
                'uf' => 'GO',
                'gratuito' => true,
                'destaque' => false,
                'publicado' => true,
            ]);
        }
    }

    protected function depoimentos(): void
    {
        if (Depoimento::count() > 0) {
            return;
        }

        $itens = [
            ['Mariana Souza', 'Mãe de atleta', 'Goiânia', 'Meu filho encontrou no Instituto muito mais que esporte: encontrou disciplina, amigos e um lugar seguro para crescer.'],
            ['Rafael Oliveira', 'Ex-aluno, hoje monitor', 'Goiânia', 'Entrei aos 9 anos para treinar jiu-jitsu. Hoje, aos 19, sou monitor do mesmo projeto que me formou.'],
            ['Professora Ana Paula', 'Escola municipal parceira', 'Goiânia', 'A parceria com o Instituto mudou o rendimento escolar dos alunos que participam dos projetos.'],
            ['Diretor Carlos Mendes', 'Escola parceira', 'Aparecida de Goiânia', 'É raro ver um projeto social com tanta organização e prestação de contas como o do Instituto.'],
            ['Beatriz Santos', 'Atleta, 13 anos', 'Goiânia', 'Eu era muito tímida antes de entrar no projeto. Hoje compito e ajudo os alunos novos.'],
        ];

        foreach ($itens as $ordem => [$nome, $papel, $cidade, $texto]) {
            Depoimento::create([
                'nome' => $nome,
                'papel' => $papel,
                'cidade' => $cidade,
                'texto' => $texto,
                'ordem' => $ordem,
                'ativo' => true,
            ]);
        }
    }

    protected function equipe(): void
    {
        if (MembroEquipe::count() > 0) {
            return;
        }

        $diretoria = [
            ['Nome Sobrenome', 'Presidente'],
            ['Nome Sobrenome', 'Vice-Presidente'],
            ['Nome Sobrenome', 'Diretor Técnico'],
        ];

        $equipe = [
            ['Nome Sobrenome', 'Coordenadora Pedagógica'],
            ['Nome Sobrenome', 'Coordenador Esportivo'],
            ['Nome Sobrenome', 'Professor de Jiu-Jitsu'],
            ['Nome Sobrenome', 'Assistente Social'],
            ['Nome Sobrenome', 'Analista de Projetos'],
        ];

        foreach ($diretoria as $ordem => [$nome, $cargo]) {
            MembroEquipe::create(['nome' => $nome, 'cargo' => $cargo, 'tipo' => 'diretoria', 'ordem' => $ordem, 'ativo' => true]);
        }

        foreach ($equipe as $ordem => [$nome, $cargo]) {
            MembroEquipe::create(['nome' => $nome, 'cargo' => $cargo, 'tipo' => 'equipe', 'ordem' => $ordem, 'ativo' => true]);
        }
    }

    protected function galerias(): void
    {
        if (Galeria::count() > 0) {
            return;
        }

        $galeria = Galeria::create([
            'titulo' => 'Nossas Atividades',
            'descricao' => 'Registros das atividades esportivas, educativas e sociais do Instituto.',
            'contexto' => 'sobre',
            'ordem' => 0,
            'ativo' => true,
        ]);

        $ordem = 0;
        foreach ($this->fotosPorPilar as $pilar => $arquivo) {
            $capa = $this->processarCapa($pilar, 'galerias/2026/08', 'foto-'.$pilar.'-'.Str::random(6), 'livre');

            if (! $capa) {
                continue;
            }

            Imagem::create([
                'imageable_type' => Galeria::class,
                'imageable_id' => $galeria->id,
                'caminho' => $capa['caminho'],
                'alt' => 'Atividade do pilar '.config("instituto.pilares_rotulo.{$pilar}"),
                'largura' => $capa['largura'],
                'altura' => $capa['altura'],
                'ordem' => $ordem++,
            ]);
        }
    }
}
