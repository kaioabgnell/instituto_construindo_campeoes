<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembroEquipe extends Model
{
    protected $table = 'membros_equipe';

    protected $fillable = [
        'nome', 'cargo', 'tipo', 'bio', 'foto', 'foto_alt',
        'instagram', 'linkedin', 'ordem', 'ativo',
    ];

    protected $casts = ['ativo' => 'boolean'];

    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }

    public function scopeTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('ordem')->orderBy('nome');
    }

    public function iniciais(): string
    {
        $partes = explode(' ', trim($this->nome));

        return mb_strtoupper(mb_substr($partes[0], 0, 1).mb_substr(end($partes), 0, 1));
    }
}
