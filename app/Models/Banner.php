<?php

namespace App\Models;

use App\Models\Concerns\LimpaCacheDaHome;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use LimpaCacheDaHome;

    protected $fillable = [
        'eyebrow', 'titulo', 'subtitulo', 'tipo',
        'imagem', 'imagem_alt', 'video', 'video_webm', 'poster',
        'cta_rotulo', 'cta_url', 'cta2_rotulo', 'cta2_url',
        'ordem', 'ativo', 'publicado_de', 'publicado_ate',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'publicado_de' => 'date',
        'publicado_ate' => 'date',
    ];

    public function scopeVigente($query)
    {
        $hoje = now()->toDateString();

        return $query->where('ativo', true)
            ->where(fn ($q) => $q->whereNull('publicado_de')->orWhere('publicado_de', '<=', $hoje))
            ->where(fn ($q) => $q->whereNull('publicado_ate')->orWhere('publicado_ate', '>=', $hoje));
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('ordem');
    }
}
