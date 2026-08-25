<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Contato;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContatoController extends Controller
{
    public function index(Request $request)
    {
        $query = Contato::query();

        if ($situacao = $request->string('situacao')->value()) {
            match ($situacao) {
                'nao-lidas' => $query->naoLido(),
                'respondidas' => $query->respondido(),
                default => null,
            };
        }

        if ($busca = $request->string('busca')->value()) {
            $query->where(fn ($q) => $q->where('nome', 'like', "%{$busca}%")
                ->orWhere('email', 'like', "%{$busca}%")
                ->orWhere('mensagem', 'like', "%{$busca}%"));
        }

        return view('painel.contatos.index', [
            'contatos' => $query->latest('created_at')->paginate(config('instituto.paginacao.painel'))->withQueryString(),
        ]);
    }

    public function show(Contato $contato)
    {
        if (! $contato->lido) {
            $contato->update(['lido' => true]);
        }

        return view('painel.contatos.show', compact('contato'));
    }

    public function lido(Contato $contato)
    {
        $contato->update(['lido' => ! $contato->lido]);

        return back()->with('sucesso', $contato->lido ? 'Marcada como lida.' : 'Marcada como não lida.');
    }

    public function respondido(Contato $contato)
    {
        $contato->update(['respondido' => ! $contato->respondido]);

        return back()->with('sucesso', $contato->respondido ? 'Marcada como respondida.' : 'Marcada como pendente.');
    }

    public function notas(Request $request, Contato $contato)
    {
        $contato->update(['notas_internas' => $request->input('notas_internas')]);

        return back()->with('sucesso', 'Notas salvas.');
    }

    public function destroy(Contato $contato)
    {
        $contato->delete();

        return back()->with('sucesso', 'Mensagem excluída. Esta ação não pode ser desfeita.');
    }

    public function exportar(Request $request): StreamedResponse
    {
        $query = Contato::query();

        if ($situacao = $request->string('situacao')->value()) {
            match ($situacao) {
                'nao-lidas' => $query->naoLido(),
                'respondidas' => $query->respondido(),
                default => null,
            };
        }

        $contatos = $query->latest('created_at')->get();

        return response()->streamDownload(function () use ($contatos) {
            $saida = fopen('php://output', 'w');
            fwrite($saida, "\xEF\xBB\xBF"); // BOM UTF-8
            fputcsv($saida, ['Data', 'Nome', 'E-mail', 'Telefone', 'Assunto', 'Mensagem', 'Consentimento', 'Situação'], ';');

            foreach ($contatos as $contato) {
                fputcsv($saida, [
                    $contato->created_at->format('d/m/Y H:i'),
                    $contato->nome,
                    $contato->email,
                    $contato->telefone,
                    $contato->assunto,
                    $contato->mensagem,
                    $contato->consentimento ? 'Sim' : 'Não',
                    $contato->respondido ? 'Respondida' : ($contato->lido ? 'Lida' : 'Não lida'),
                ], ';');
            }

            fclose($saida);
        }, 'contatos-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
