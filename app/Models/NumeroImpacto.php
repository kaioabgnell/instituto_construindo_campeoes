<?php

namespace App\Models;

use App\Models\Concerns\LimpaCacheDaHome;
use Illuminate\Database\Eloquent\Model;

class NumeroImpacto extends Model
{
    use LimpaCacheDaHome;

    protected $table = 'numeros_impacto';

    protected $fillable = ['valor', 'prefixo', 'sufixo', 'rotulo', 'icone', 'ordem', 'ativo'];

    protected $casts = ['ativo' => 'boolean', 'valor' => 'integer'];

    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('ordem');
    }
}
