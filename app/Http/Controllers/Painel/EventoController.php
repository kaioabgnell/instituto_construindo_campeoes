<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use App\Models\Projeto;
use App\Models\TipoEvento;
use App\Services\ProcessadorDeImagem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventoController extends Controller
{
    public function index(Request $request)
    {
        $query = Evento::with(['tipoEvento', 'projeto']);

        if ($busca = $request->string('busca')->value()) {
            $query->where('titulo', 'like', "%{$busca}%");
        }
        if ($quando = $request->string('quando')->value()) {
            $quando === 'proximos' ? $query->proximos() : $query->realizados();
        }

        return view('painel.eventos.index', [
            'eventos' => $query->orderByDesc('data_inicio')->paginate(config('instituto.paginacao.painel'))->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('painel.eventos.form', [
            'evento' => new Evento,
            'tipos' => TipoEvento::ativo()->ordenado()->get(),
            'projetos' => Projeto::ordenado()->get(),
        ]);
    }

    public function store(Request $request, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarCapa($request, $dados, $processador);

        Evento::create($dados);

        return redirect()->route('painel.eventos.index')->with('sucesso', 'Evento salvo.');
    }

    public function edit(Evento $evento)
    {
        return view('painel.eventos.form', [
            'evento' => $evento->load('imagens'),
            'tipos' => TipoEvento::ativo()->ordenado()->get(),
            'projetos' => Projeto::ordenado()->get(),
        ]);
    }

    public function update(Request $request, Evento $evento, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarCapa($request, $dados, $processador);

        $evento->update($dados);

        return redirect()->route('painel.eventos.index')->with('sucesso', 'Evento atualizado.');
    }

    public function destroy(Evento $evento)
    {
        $evento->delete();

        return back()->with('sucesso', 'Evento movido para a lixeira.');
    }

    public function lixeira()
    {
        return view('painel.eventos.lixeira', [
            'eventos' => Evento::onlyTrashed()->latest('deleted_at')->paginate(config('instituto.paginacao.painel')),
        ]);
    }

    public function restaurar(int $id)
    {
        Evento::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('sucesso', 'Evento restaurado.');
    }

    public function excluirDefinitivamente(int $id)
    {
        Evento::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('sucesso', 'Evento excluído definitivamente.');
    }

    protected function validarDados(Request $request): array
    {
        return $request->validate([
            'tipo_evento_id' => ['nullable', 'exists:tipos_evento,id'],
            'projeto_id' => ['nullable', 'exists:projetos,id'],
            'titulo' => ['required', 'string', 'max:200'],
            'resumo' => ['required', 'string', 'max:320'],
            'corpo' => ['nullable', 'string'],
            'imagem_capa_alt' => ['nullable', 'string', 'max:180'],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
            'dia_inteiro' => ['nullable', 'boolean'],
            'local_nome' => ['required', 'string', 'max:160'],
            'local_endereco' => ['nullable', 'string', 'max:255'],
            'cidade' => ['required', 'string', 'max:80'],
            'uf' => ['required', 'string', 'max:2'],
            'inscricao_url' => ['nullable', 'string', 'max:255'],
            'gratuito' => ['nullable', 'boolean'],
            'destaque' => ['nullable', 'boolean'],
            'publicado' => ['nullable', 'boolean'],
        ], [
            'data_fim.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]) + [
            'dia_inteiro' => $request->boolean('dia_inteiro'),
            'gratuito' => $request->boolean('gratuito', true),
            'destaque' => $request->boolean('destaque'),
            'publicado' => $request->boolean('publicado', true),
        ];
    }

    protected function processarCapa(Request $request, array &$dados, ProcessadorDeImagem $processador): void
    {
        if (! $request->hasFile('imagem_capa')) {
            unset($dados['imagem_capa']);

            return;
        }

        $nomeBase = Str::slug($dados['titulo']).'-'.Str::random(6);
        $resultado = $processador->processar($request->file('imagem_capa')->getRealPath(), 'eventos/'.now()->format('Y/m'), $nomeBase, 'capa');
        $dados['imagem_capa'] = $resultado['caminho'];
        $dados['imagem_capa_alt'] = $request->input('imagem_capa_alt', $dados['titulo']);
    }
}
