<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Configuracao extends Model
{
    protected $table = 'configuracoes';

    protected $fillable = ['chave', 'valor', 'grupo', 'tipo', 'rotulo', 'ajuda', 'ordem'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('configuracoes.todas'));
        static::deleted(fn () => Cache::forget('configuracoes.todas'));
    }

    public static function valor(string $chave, ?string $padrao = null): ?string
    {
        return static::todas()->get($chave)?->valor ?? $padrao;
    }

    public static function grupo(string $grupo)
    {
        return static::todas()->where('grupo', $grupo)->sortBy('ordem');
    }

    protected static function todas()
    {
        return Cache::rememberForever('configuracoes.todas', fn () => static::all()->keyBy('chave'));
    }
}
