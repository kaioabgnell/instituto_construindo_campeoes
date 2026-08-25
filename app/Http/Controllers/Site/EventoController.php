<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use App\Models\TipoEvento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'quando' => ['nullable', Rule::in(['proximos', 'realizados', 'todos'])],
            'de' => ['nullable', 'date'],
            'ate' => ['nullable', 'date', 'after_or_equal:de'],
        ]);

        $quando = $request->string('quando')->value() ?: 'proximos';
        $tipo = $request->string('tipo')->value();

        $query = Evento::publicado()->with('tipoEvento');

        if ($tipo) {
            $query->whereHas('tipoEvento', fn ($q) => $q->where('slug', $tipo));
        }

        if ($de = $request->date('de')) {
            $query->where('data_inicio', '>=', $de->startOfDay());
        }

        if ($ate = $request->date('ate')) {
            $query->where('data_inicio', '<=', $ate->endOfDay());
        }

        match ($quando) {
            'proximos' => $query->proximos(),
            'realizados' => $query->realizados(),
            default => $query->orderByDesc('data_inicio'),
        };

        $eventos = $query->paginate(config('instituto.paginacao.eventos'))->withQueryString();

        $avisoSemProximos = false;
        if ($quando === 'proximos' && $eventos->isEmpty() && ! $tipo && ! $de && ! $ate) {
            $avisoSemProximos = true;
            $eventos = Evento::publicado()->realizados()->paginate(config('instituto.paginacao.eventos'));
        }

        seo()->titulo('Agenda de Eventos')->jsonLd(seo()->breadcrumbJsonLd([
            ['nome' => 'Home', 'url' => route('home')],
            ['nome' => 'Projetos e Eventos', 'url' => route('projetos.index')],
            ['nome' => 'Eventos'],
        ]));

        if ($tipo || $de || $ate || $quando !== 'proximos') {
            seo()->noindex();
        }

        return view('site.eventos.index', [
            'eventos' => $eventos,
            'tipos' => TipoEvento::ativo()->ordenado()->get(),
            'quando' => $quando,
            'tipoAtivo' => $tipo,
            'avisoSemProximos' => $avisoSemProximos,
        ]);
    }

    public function show(Evento $evento)
    {
        seo()->titulo("{$evento->titulo} — {$evento->data_inicio->translatedFormat('d \d\e F')}", comSufixo: true)
            ->descricao($evento->resumo)
            ->imagem($evento->imagem_capa ? asset('midia/'.$evento->imagem_capa) : null)
            ->jsonLd([
                '@context' => 'https://schema.org',
                '@type' => 'Event',
                'name' => $evento->titulo,
                'startDate' => $evento->data_inicio->toIso8601String(),
                'endDate' => $evento->data_fim?->toIso8601String(),
                'eventStatus' => 'https://schema.org/EventScheduled',
                'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                'location' => [
                    '@type' => 'Place',
                    'name' => $evento->local_nome,
                    'address' => $evento->local_endereco,
                ],
                'isAccessibleForFree' => $evento->gratuito,
                'organizer' => ['@type' => 'Organization', 'name' => 'Instituto Construindo Campeões', 'url' => url('/')],
            ])
            ->jsonLd(seo()->breadcrumbJsonLd([
                ['nome' => 'Home', 'url' => route('home')],
                ['nome' => 'Projetos e Eventos', 'url' => route('projetos.index')],
                ['nome' => 'Eventos', 'url' => route('eventos.index')],
                ['nome' => $evento->titulo],
            ]));

        return view('site.eventos.show', [
            'evento' => $evento->load(['imagens', 'projeto', 'tipoEvento']),
        ]);
    }
}
