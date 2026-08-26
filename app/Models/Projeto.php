<?php

namespace App\Models;

use App\Models\Concerns\LimpaCacheDaHome;
use App\Models\Concerns\TemSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Projeto extends Model
{
    use LimpaCacheDaHome, TemSlug, SoftDeletes;

    protected $fillable = [
        'titulo', 'slug', 'resumo', 'corpo', 'pilar',
        'imagem_capa', 'imagem_capa_alt', 'local', 'publico_alvo',
        'beneficiados', 'periodo_inicio', 'periodo_fim', 'parceiros',
        'status', 'destaque', 'ordem', 'meta_titulo', 'meta_descricao',
    ];

    protected $casts = [
        'beneficiados' => 'integer',
        'periodo_inicio' => 'date',
        'periodo_fim' => 'date',
        'destaque' => 'boolean',
    ];

    protected string $slugOrigem = 'titulo';

    public function eventos()
    {
        return $this->hasMany(Evento::class);
    }

    public function imagens()
    {
        return $this->morphMany(Imagem::class, 'imageable')->ordenado();
    }

    public function scopeAtivo($query)
    {
        return $query->where('status', 'ativo');
    }

    public function scopeDestaque($query)
    {
        return $query->where('destaque', true);
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('ordem')->orderByDesc('created_at');
    }

    public function pilarRotulo(): string
    {
        return config("instituto.pilares_rotulo.{$this->pilar}");
    }

    public function pilarIcone(): string
    {
        return config("instituto.pilares_icone.{$this->pilar}");
    }

    public function pilarGrau(): int
    {
        return config("instituto.pilares_grau.{$this->pilar}");
    }

    public function parceirosLista(): array
    {
        return $this->parceiros ? array_filter(explode("\n", $this->parceiros)) : [];
    }

    public function corpoHtml(): string
    {
        return \App\Services\RenderizadorDeMarkdown::paraHtml($this->corpo ?? '');
    }
}
