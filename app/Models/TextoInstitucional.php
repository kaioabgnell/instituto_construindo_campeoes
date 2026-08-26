<?php

namespace App\Models;

use App\Models\Concerns\LimpaCacheDaHome;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class TextoInstitucional extends Model
{
    use LimpaCacheDaHome;

    protected $table = 'textos_institucionais';

    protected $fillable = ['chave', 'titulo', 'subtitulo', 'corpo', 'imagem', 'imagem_alt', 'ordem'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('textos.todos'));
    }

    public static function porChave(string $chave): ?self
    {
        return static::todos()->get($chave);
    }

    protected static function todos()
    {
        return Cache::remember('textos.todos', 600, fn () => static::all()->keyBy('chave'));
    }
}
