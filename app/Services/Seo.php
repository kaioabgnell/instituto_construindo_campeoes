<?php

namespace App\Services;

use App\Models\Configuracao;

class Seo
{
    protected string $titulo;

    protected string $descricao;

    protected ?string $imagemOg = null;

    protected string $tipo = 'website';

    protected array $jsonLd = [];

    protected bool $noindex = false;

    public function __construct()
    {
        $this->titulo = Configuracao::valor('seo_titulo_padrao', 'Instituto Construindo Campeões');
        $this->descricao = Configuracao::valor('seo_descricao_padrao', '');
        $this->imagemOg = Configuracao::valor('seo_imagem_og');
    }

    public function titulo(string $titulo, bool $comSufixo = true): static
    {
        $this->titulo = $comSufixo ? "{$titulo} — Instituto Construindo Campeões" : $titulo;

        return $this;
    }

    public function descricao(string $descricao): static
    {
        $this->descricao = \Illuminate\Support\Str::limit(strip_tags($descricao), 160);

        return $this;
    }

    public function imagem(?string $url): static
    {
        if ($url) {
            $this->imagemOg = $url;
        }

        return $this;
    }

    public function tipo(string $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function jsonLd(array $dados): static
    {
        $this->jsonLd[] = $dados;

        return $this;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getDescricao(): string
    {
        return $this->descricao ?: 'Instituto Construindo Campeões — Esporte, educação, cidadania e transformação em Goiás.';
    }

    public function getImagemOg(): string
    {
        $imagem = $this->imagemOg ?: '/estaticos/img/og-padrao.jpg';

        return str_starts_with($imagem, 'http') ? $imagem : url($imagem);
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function noindex(): static
    {
        $this->noindex = true;

        return $this;
    }

    public function getRobots(): string
    {
        return $this->noindex
            ? 'noindex, follow'
            : 'index, follow, max-image-preview:large, max-snippet:-1';
    }

    public function organizacaoJsonLd(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'NGO',
            'name' => 'Instituto Construindo Campeões',
            'url' => url('/'),
            'logo' => url('/estaticos/img/logo-quadrada.webp'),
            'slogan' => config('instituto.slogan'),
            'email' => Configuracao::valor('contato_email'),
            'telephone' => Configuracao::valor('contato_telefone'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => Configuracao::valor('contato_endereco'),
                'addressLocality' => Configuracao::valor('contato_cidade'),
                'addressRegion' => Configuracao::valor('contato_uf'),
                'postalCode' => Configuracao::valor('contato_cep'),
                'addressCountry' => 'BR',
            ],
            'sameAs' => array_values(array_filter([
                Configuracao::valor('rede_instagram'),
                Configuracao::valor('rede_facebook'),
                Configuracao::valor('rede_youtube'),
                Configuracao::valor('rede_linkedin'),
            ])),
        ];
    }

    public function breadcrumbJsonLd(array $itens): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($itens)->values()->map(fn ($item, $indice) => [
                '@type' => 'ListItem',
                'position' => $indice + 1,
                'name' => $item['nome'],
                'item' => $item['url'] ?? null,
            ])->toArray(),
        ];
    }

    public function todosOsJsonLd(): array
    {
        return array_merge([$this->organizacaoJsonLd()], $this->jsonLd);
    }
}
