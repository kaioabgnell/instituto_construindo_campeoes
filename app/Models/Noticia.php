<?php

namespace App\Models;

use App\Models\Concerns\LimpaCacheDaHome;
use App\Models\Concerns\TemSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Noticia extends Model
{
    use LimpaCacheDaHome, TemSlug, SoftDeletes;

    protected $fillable = [
        'categoria_id', 'titulo', 'slug', 'resumo', 'corpo',
        'imagem_capa', 'imagem_capa_alt', 'autor',
        'publicado_em', 'status', 'destaque', 'visualizacoes',
        'meta_titulo', 'meta_descricao',
    ];

    protected $casts = [
        'publicado_em' => 'datetime',
        'destaque' => 'boolean',
        'visualizacoes' => 'integer',
    ];

    protected string $slugOrigem = 'titulo';

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function imagens()
    {
        return $this->morphMany(Imagem::class, 'imageable')->ordenado();
    }

    public function scopePublicado($query)
    {
        return $query->where('status', 'publicado')->where('publicado_em', '<=', now());
    }

    public function scopeDestaque($query)
    {
        return $query->where('destaque', true);
    }

    public function metaTitulo(): string
    {
        return $this->meta_titulo ?: $this->titulo;
    }

    public function metaDescricao(): string
    {
        return $this->meta_descricao ?: $this->resumo;
    }

    public function corpoHtml(): string
    {
        return \App\Services\RenderizadorDeMarkdown::paraHtml($this->corpo ?? '');
    }
}
