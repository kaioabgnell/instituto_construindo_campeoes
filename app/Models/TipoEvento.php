<?php

namespace App\Models;

use App\Models\Concerns\TemSlug;
use Illuminate\Database\Eloquent\Model;

class TipoEvento extends Model
{
    use TemSlug;

    protected $table = 'tipos_evento';

    protected $fillable = ['nome', 'slug', 'icone', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    protected string $slugOrigem = 'nome';

    public function eventos()
    {
        return $this->hasMany(Evento::class);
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
