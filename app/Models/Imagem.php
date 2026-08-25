<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imagem extends Model
{
    protected $table = 'imagens';

    protected $fillable = ['caminho', 'alt', 'legenda', 'largura', 'altura', 'ordem'];

    public function imageable()
    {
        return $this->morphTo();
    }

    public function scopeOrdenado($query)
    {
        return $query->orderBy('ordem');
    }

    public function url(int $largura = 800, string $formato = 'webp'): string
    {
        $base = pathinfo($this->caminho, PATHINFO_DIRNAME);
        $nome = pathinfo($this->caminho, PATHINFO_FILENAME);

        return asset("midia/{$base}/{$nome}-{$largura}.{$formato}");
    }
}
