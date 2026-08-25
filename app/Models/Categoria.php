<?php

namespace App\Models;

use App\Models\Concerns\TemSlug;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use TemSlug;

    protected $fillable = ['nome', 'slug', 'descricao', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    protected string $slugOrigem = 'nome';

    public function noticias()
    {
        return $this->hasMany(Noticia::class);
    }

    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('ordem')->orderBy('nome');
    }
}
