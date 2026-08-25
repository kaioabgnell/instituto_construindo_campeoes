<?php

namespace App\Models;

use App\Models\Concerns\TemSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evento extends Model
{
    use TemSlug, SoftDeletes;

    protected $fillable = [
        'tipo_evento_id', 'projeto_id', 'titulo', 'slug', 'resumo', 'corpo',
        'imagem_capa', 'imagem_capa_alt', 'data_inicio', 'data_fim', 'dia_inteiro',
        'local_nome', 'local_endereco', 'cidade', 'uf',
        'inscricao_url', 'gratuito', 'destaque', 'publicado',
    ];

    protected $casts = [
        'data_inicio' => 'datetime',
        'data_fim' => 'datetime',
        'dia_inteiro' => 'boolean',
        'gratuito' => 'boolean',
        'destaque' => 'boolean',
        'publicado' => 'boolean',
    ];

    protected string $slugOrigem = 'titulo';

    public function tipoEvento()
    {
        return $this->belongsTo(TipoEvento::class);
    }

    public function projeto()
    {
        return $this->belongsTo(Projeto::class);
    }

    public function imagens()
    {
        return $this->morphMany(Imagem::class, 'imageable')->ordenado();
    }

    public function scopePublicado($query)
    {
        return $query->where('publicado', true);
    }

    public function scopeProximos($query)
    {
        return $query->where(fn ($q) => $q->where('data_fim', '>=', now())
                ->orWhere(fn ($q2) => $q2->whereNull('data_fim')->where('data_inicio', '>=', now())))
            ->orderBy('data_inicio');
    }

    public function scopeRealizados($query)
    {
        return $query->where(fn ($q) => $q->where('data_fim', '<', now())
                ->orWhere(fn ($q2) => $q2->whereNull('data_fim')->where('data_inicio', '<', now())))
            ->orderByDesc('data_inicio');
    }

    public function status(): string
    {
        $referencia = $this->data_fim ?? $this->data_inicio;

        return $referencia->isFuture() || $referencia->isToday() ? 'proximo' : 'realizado';
    }

    public function periodoFormatado(): string
    {
        $fmt = fn ($d) => $d->translatedFormat('d \d\e F \d\e Y');

        if (! $this->data_fim || $this->data_inicio->isSameDay($this->data_fim)) {
            return $this->dia_inteiro
                ? $fmt($this->data_inicio)
                : $fmt($this->data_inicio).' às '.$this->data_inicio->format('H\hi');
        }

        return $fmt($this->data_inicio).' a '.$fmt($this->data_fim);
    }

    public function corpoHtml(): string
    {
        return \App\Services\RenderizadorDeMarkdown::paraHtml($this->corpo ?? '');
    }
}
