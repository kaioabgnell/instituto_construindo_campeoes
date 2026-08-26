<?php

namespace Database\Seeders;

use App\Models\TextoInstitucional;
use Illuminate\Database\Seeder;

class TextoInstitucionalSeeder extends Seeder
{
    public function run(): void
    {
        $textos = [
            [
                'chave' => 'home_resumo',
                'titulo' => 'Construímos oportunidades, não só campeões',
                'subtitulo' => 'QUEM SOMOS',
                'corpo' => "<p>O Instituto Construindo Campeões nasceu do desejo de ampliar o alcance de ações sociais, esportivas e educativas no Estado de Goiás por meio de projetos estruturados, acessíveis e transformadores. Ao longo da sua história, a instituição passou por um processo evolutivo que reflete seu crescimento e seu compromisso com a melhoria contínua.</p><p>Trabalhamos com o esporte como porta de entrada. É pelo tatame, pela quadra e pelo campo que crianças e jovens chegam até nós — e é pela educação, pela cultura e pela cidadania que eles seguem. Cada projeto é desenhado para valorizar a identidade e a diversidade do povo goiano, sempre com sustentabilidade, acessibilidade e inclusão social como prioridade.</p>",
            ],
            [
                'chave' => 'home_expansao_interior',
                'titulo' => 'Conselho de Campeões: eventos mais perto de casa',
                'subtitulo' => 'PRÓXIMO PASSO',
                'corpo' => "<p>Hoje, competir de verdade quase sempre significa viajar até Goiânia. É difícil para um professor do interior organizar um evento à altura sem se deslocar até a capital — e é exatamente isso que o Instituto quer mudar.</p><p>Está em construção o <strong>Conselho de Campeões</strong>, uma frente dedicada a levar competições e eventos de qualidade para dentro do interior de Goiás, para que nenhum aluno precise sair da sua cidade para viver a experiência de competir.</p>",
            ],
            [
                'chave' => 'sobre_historia',
                'titulo' => 'Uma história construída em Goiás',
                'subtitulo' => 'NOSSA TRAJETÓRIA',
                'corpo' => "<p>Criado em 2019, o projeto Construindo Campeões oferece aulas de diversas modalidades de artes marciais, como karatê, judô, wrestling, taekwondo e jiu-jitsu. O projeto surgiu em Goiânia, com aulas no Jardim Guanabara, e em 2020 foi expandido para quatro cidades da região do Entorno do Distrito Federal: Luziânia, Novo Gama, Águas Lindas de Goiás e Valparaíso de Goiás. Em seguida, diversas outras localidades goianas receberam o projeto.</p><p>Além das aulas, o Governo de Goiás disponibiliza kimonos e luvas para o uso durante a prática esportiva, oportunizando aos jovens a experiência de treinar e competir com equipamentos de alta qualidade, equiparados aos utilizados por atletas de alta performance.</p><p>Em 2021 aconteceu um novo processo de expansão do projeto com novos núcleos, como em Edeia, Indiara, Jaraguá e Uruaçu, com capacidade de atendimento de 200 alunos em cada cidade. Atualmente, mais de 14 mil alunos estão matriculados no projeto, em mais de 100 municípios goianos.</p><p>O público-alvo de atendimento do Construindo Campeões são crianças e adolescentes matriculados na rede pública de ensino e adultos de baixa renda, oferecendo uma opção de prática esportiva que os tira da ociosidade, além de transmitir valores fundamentais para a formação do ser humano, como disciplina, companheirismo, ética e convivência social.</p>",
            ],
            [
                'chave' => 'missao',
                'titulo' => 'Missão',
                'corpo' => '<p>Ampliar o acesso de crianças e jovens goianos ao esporte, à educação, à cultura e à cidadania, por meio de projetos estruturados que valorizem a identidade e a diversidade do povo de Goiás e que gerem transformação real e mensurável.</p>',
            ],
            [
                'chave' => 'visao',
                'titulo' => 'Visão',
                'corpo' => '<p>Ser reconhecido em Goiás como referência na gestão de projetos socioesportivos e educativos, pela qualidade técnica das ações, pela transparência na prestação de contas e pelo impacto duradouro na vida de quem atendemos.</p>',
            ],
            [
                'chave' => 'valores',
                'titulo' => 'Valores',
                'corpo' => '<ul><li><strong>Inclusão social</strong> — nenhuma criança fica de fora por falta de condição.</li><li><strong>Acessibilidade</strong> — projetos pensados para todos os corpos e todas as realidades.</li><li><strong>Sustentabilidade</strong> — ações que se mantêm depois do fim do edital.</li><li><strong>Identidade goiana</strong> — o território e a cultura local no centro de cada projeto.</li><li><strong>Transparência</strong> — cada recurso recebido é prestado em conta.</li><li><strong>Melhoria contínua</strong> — medir, aprender e refazer melhor.</li></ul>',
            ],
            [
                'chave' => 'pilar_esporte',
                'titulo' => 'Esporte',
                'corpo' => '<p>É por onde tudo começa. O esporte é a porta de entrada: traz a criança, cria vínculo, ensina disciplina e mostra que esforço tem resultado. Do tatame à quadra, é a primeira conquista.</p>',
            ],
            [
                'chave' => 'pilar_educacao',
                'titulo' => 'Educação',
                'corpo' => '<p>Quem entra pelo esporte fica pela educação. Reforço escolar, oficinas de leitura e acompanhamento pedagógico caminham junto com o treino — porque não existe campeão sem escola.</p>',
            ],
            [
                'chave' => 'pilar_cidadania',
                'titulo' => 'Cidadania',
                'corpo' => '<p>Aprender a conviver, a decidir em grupo e a reconhecer direitos e deveres. É aqui que a criança entende que pertence a um lugar e que aquele lugar também é responsabilidade dela.</p>',
            ],
            [
                'chave' => 'pilar_transformacao',
                'titulo' => 'Transformação',
                'corpo' => '<p>O resultado. Jovens que voltam como monitores, famílias que se aproximam da escola, comunidades que passam a ocupar seus espaços. Transformação não é um evento — é o que sobra depois.</p>',
            ],
            [
                'chave' => 'doe_intro',
                'titulo' => 'Sua doação vira oportunidade',
                'subtitulo' => 'APOIE',
                'corpo' => '<p>Cada real doado ao Instituto Construindo Campeões chega em forma de treino, material escolar, transporte e alimentação para crianças e jovens de Goiás. Não há intermediário e não há taxa: a doação por PIX vai direto para a conta do Instituto.</p>',
            ],
            [
                'chave' => 'doe_impacto',
                'titulo' => 'O que sua doação custeia',
                'corpo' => '<ul><li><strong>R$ 30</strong> — Material escolar de uma criança por um mês</li><li><strong>R$ 50</strong> — Um mês completo de participação em um projeto</li><li><strong>R$ 100</strong> — Kimono e faixa para um novo aluno</li><li><strong>R$ 250</strong> — Transporte de uma equipe para uma competição</li><li><strong>Outro valor</strong> — Qualquer quantia entra no mesmo lugar: no projeto.</li></ul>',
            ],
            [
                'chave' => 'doe_transparencia',
                'titulo' => 'Para onde vai sua doação',
                'corpo' => '<ul><li><strong>60%</strong> — Execução dos projetos: professores, materiais e espaços.</li><li><strong>20%</strong> — Alimentação e transporte dos atendidos.</li><li><strong>15%</strong> — Estrutura, equipamentos e manutenção.</li><li><strong>5%</strong> — Administração e prestação de contas.</li></ul><p>O Instituto presta contas de todos os recursos recebidos. Para solicitar nossos relatórios, escreva para contato@institutoconstruindocampeoes.com.br.</p>',
            ],
            [
                'chave' => 'privacidade',
                'titulo' => 'Política de Privacidade',
                'corpo' => $this->politicaDePrivacidade(),
            ],
        ];

        foreach ($textos as $ordem => $texto) {
            TextoInstitucional::updateOrCreate(
                ['chave' => $texto['chave']],
                $texto + ['ordem' => $ordem]
            );
        }
    }

    protected function politicaDePrivacidade(): string
    {
        return <<<'HTML'
<h2 id="controlador">1. Quem é o controlador</h2>
<p>O Instituto Construindo Campeões, CNPJ [PLACEHOLDER], com sede em [PLACEHOLDER], é o controlador dos dados pessoais tratados por meio deste site.</p>
<h2 id="encarregado">2. Encarregado (DPO)</h2>
<p>Dúvidas sobre privacidade podem ser enviadas para privacidade@institutoconstruindocampeoes.com.br.</p>
<h2 id="dados">3. Quais dados coletamos</h2>
<p>Formulário de contato: nome, e-mail, telefone (opcional), assunto e mensagem. Dados técnicos: endereço IP, navegador e data/hora de acesso.</p>
<h2 id="uso">4. Para que usamos</h2>
<p>Responder à sua mensagem; prevenir abusos e fraudes; e, com o seu consentimento, medir de forma agregada o uso do site.</p>
<h2 id="base-legal">5. Base legal</h2>
<p>Consentimento (art. 7º, I) para o formulário e para a análise de audiência; legítimo interesse (art. 7º, IX) para segurança e prevenção de abuso.</p>
<h2 id="compartilhamento">6. Compartilhamento</h2>
<p>Não vendemos dados. Compartilhamos apenas com o provedor de hospedagem, o provedor de e-mail e, com consentimento, o Google Analytics e o Google Maps.</p>
<h2 id="cookies">7. Cookies</h2>
<p>Cookies necessários mantêm o site funcionando. Cookies de análise só são ativados após seu consentimento explícito.</p>
<h2 id="retencao">8. Retenção</h2>
<p>Mensagens de contato são mantidas por 24 meses. Registros técnicos, por 6 meses.</p>
<h2 id="direitos">9. Seus direitos</h2>
<p>Você pode solicitar confirmação, acesso, correção, anonimização, portabilidade, eliminação e informação sobre o compartilhamento dos seus dados, além de revogar o consentimento a qualquer momento, escrevendo para o encarregado.</p>
<h2 id="seguranca">10. Segurança</h2>
<p>Utilizamos conexão HTTPS, senhas com hash e acesso restrito ao painel administrativo.</p>
<h2 id="menores">11. Menores de idade</h2>
<p>O Instituto atende crianças e adolescentes. O site não coleta dados pessoais de menores. Fotos de crianças publicadas em notícias e galerias possuem autorização de uso de imagem assinada pelo responsável.</p>
<h2 id="alteracoes">12. Alterações</h2>
<p>Esta política pode ser atualizada. Última atualização: [PLACEHOLDER].</p>
HTML;
    }
}
