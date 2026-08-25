<?php

namespace Database\Seeders;

use App\Models\Configuracao;
use Illuminate\Database\Seeder;

class ConfiguracaoSeeder extends Seeder
{
    public function run(): void
    {
        $linhas = [
            // grupo, chave, tipo, rotulo, valor, ajuda
            ['contato', 'contato_email', 'email', 'E-mail de contato', 'contato@institutoconstruindocampeoes.com.br', null],
            ['contato', 'contato_email_formulario', 'email', 'E-mail que recebe o formulário', 'contato@institutoconstruindocampeoes.com.br', null],
            ['contato', 'contato_telefone', 'tel', 'Telefone', '(62) 0000-0000', '[PLACEHOLDER]'],
            ['contato', 'contato_celular', 'tel', 'Celular', '(62) 90000-0000', '[PLACEHOLDER]'],
            ['contato', 'contato_endereco', 'texto', 'Endereço', 'Rua Exemplo, 000 — Setor Central', '[PLACEHOLDER]'],
            ['contato', 'contato_cidade', 'texto', 'Cidade', 'Goiânia', null],
            ['contato', 'contato_uf', 'texto', 'UF', 'GO', null],
            ['contato', 'contato_cep', 'texto', 'CEP', '74000-000', '[PLACEHOLDER]'],
            ['contato', 'contato_horario', 'texto', 'Horário de atendimento', 'Segunda a sexta, 8h às 18h', null],
            ['contato', 'contato_cnpj', 'texto', 'CNPJ', '00.000.000/0001-00', '[PLACEHOLDER]'],
            ['mapa', 'mapa_embed_url', 'url', 'URL do iframe do Google Maps', '', '[PLACEHOLDER]'],
            ['mapa', 'mapa_lat', 'texto', 'Latitude', '-16.6869', '[PLACEHOLDER]'],
            ['mapa', 'mapa_lng', 'texto', 'Longitude', '-49.2648', '[PLACEHOLDER]'],
            ['whatsapp', 'whatsapp_numero', 'tel', 'WhatsApp (E.164, só dígitos)', '5562900000000', '[PLACEHOLDER]'],
            ['whatsapp', 'whatsapp_mensagem', 'textarea', 'Mensagem pré-preenchida', 'Olá! Gostaria de saber mais sobre o Instituto.', null],
            ['pix', 'pix_chave', 'texto', 'Chave PIX', 'pix@institutoconstruindocampeoes.com.br', '[PLACEHOLDER]'],
            ['pix', 'pix_tipo', 'texto', 'Tipo de chave', 'email', null],
            ['pix', 'pix_beneficiario', 'texto', 'Nome do beneficiário', 'Instituto Construindo Campeoes', null],
            ['pix', 'pix_cidade', 'texto', 'Cidade do beneficiário', 'GOIANIA', null],
            ['pix', 'banco_nome', 'texto', 'Banco', 'Banco Exemplo S.A.', '[PLACEHOLDER]'],
            ['pix', 'banco_agencia', 'texto', 'Agência', '0000', '[PLACEHOLDER]'],
            ['pix', 'banco_conta', 'texto', 'Conta', '00000-0', '[PLACEHOLDER]'],
            ['pix', 'banco_tipo', 'texto', 'Tipo de conta', 'Conta corrente', null],
            ['pix', 'banco_titular', 'texto', 'Titular', 'Instituto Construindo Campeões', null],
            ['pix', 'banco_cnpj', 'texto', 'CNPJ do titular', '00.000.000/0001-00', '[PLACEHOLDER]'],
            ['redes', 'rede_instagram', 'url', 'Instagram', 'https://instagram.com/institutoconstruindocampeoes', '[PLACEHOLDER]'],
            ['redes', 'rede_facebook', 'url', 'Facebook', 'https://facebook.com/institutoconstruindocampeoes', '[PLACEHOLDER]'],
            ['redes', 'rede_youtube', 'url', 'YouTube', '', '[PLACEHOLDER]'],
            ['redes', 'rede_linkedin', 'url', 'LinkedIn', '', '[PLACEHOLDER]'],
            ['seo', 'seo_titulo_padrao', 'texto', 'Título padrão (SEO)', 'Instituto Construindo Campeões', null],
            ['seo', 'seo_descricao_padrao', 'textarea', 'Descrição padrão (SEO)', 'Esporte, educação, cidadania e transformação para crianças e jovens em Goiás. Oportunidades que transformam vidas.', null],
            ['seo', 'seo_imagem_og', 'imagem', 'Imagem OG padrão (1200×630)', '/estaticos/img/og-padrao.jpg', null],
            ['seo', 'seo_ga4_id', 'texto', 'ID do Google Analytics 4', '', '[PLACEHOLDER — só carrega com consentimento]'],
        ];

        foreach ($linhas as $ordem => [$grupo, $chave, $tipo, $rotulo, $valor, $ajuda]) {
            Configuracao::updateOrCreate(
                ['chave' => $chave],
                compact('grupo', 'tipo', 'rotulo', 'valor', 'ajuda') + ['ordem' => $ordem]
            );
        }
    }
}
