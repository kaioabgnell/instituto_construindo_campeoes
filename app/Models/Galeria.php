<?php

namespace App\Models;

use App\Models\Concerns\TemSlug;
use Illuminate\Database\Eloquent\Model;

class Galeria extends Model
{
    use TemSlug;

    protected $fillable = ['titulo', 'slug', 'descricao', 'contexto', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    protected string $slugOrigem = 'titulo';

    public function imagens()
    {
        return $this->morphMany(Imagem::class, 'imageable')->ordenado();
    }

    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }

    public function scopeContexto($query, string $contexto)
    {
        return $query->where('contexto', $contexto);
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('ordem');
    }
}
