<?php

namespace App\Models;

use App\Models\Concerns\LimpaCacheDaHome;
use Illuminate\Database\Eloquent\Model;

class Depoimento extends Model
{
    use LimpaCacheDaHome;

    protected $fillable = ['nome', 'papel', 'cidade', 'texto', 'foto', 'foto_alt', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('ordem');
    }
}
