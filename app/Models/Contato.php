<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contato extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'nome', 'email', 'telefone', 'assunto', 'mensagem', 'consentimento',
        'ip', 'user_agent', 'origem', 'lido', 'respondido', 'email_entregue', 'notas_internas',
    ];

    protected $casts = [
        'consentimento' => 'boolean',
        'lido' => 'boolean',
        'respondido' => 'boolean',
        'email_entregue' => 'boolean',
    ];

    public function scopeNaoLido($query)
    {
        return $query->where('lido', false);
    }

    public function scopeRespondido($query)
    {
        return $query->where('respondido', true);
    }
}
