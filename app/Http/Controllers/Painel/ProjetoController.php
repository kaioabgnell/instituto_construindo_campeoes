<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Projeto;
use App\Services\ProcessadorDeImagem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjetoController extends Controller
{
    public function index(Request $request)
    {
        $query = Projeto::query();

        if ($busca = $request->string('busca')->value()) {
            $query->where('titulo', 'like', "%{$busca}%");
        }
        if ($pilar = $request->string('pilar')->value()) {
            $query->where('pilar', $pilar);
        }

        return view('painel.projetos.index', [
            'projetos' => $query->ordenado()->paginate(config('instituto.paginacao.painel'))->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('painel.projetos.form', ['projeto' => new Projeto]);
    }

    public function store(Request $request, ProcessadorDeImagem $processador)
    {
        $request->validate(['imagem_capa' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:6144']]);

        $dados = $this->validarDados($request);
        $this->processarCapa($request, $dados, $processador);

        Projeto::create($dados);

        return redirect()->route('painel.projetos.index')->with('sucesso', 'Projeto salvo.');
    }

    public function edit(Projeto $projeto)
    {
        return view('painel.projetos.form', ['projeto' => $projeto->load('imagens')]);
    }

    public function update(Request $request, Projeto $projeto, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarCapa($request, $dados, $processador);

        $projeto->update($dados);

        return redirect()->route('painel.projetos.index')->with('sucesso', 'Projeto atualizado.');
    }

    public function destroy(Projeto $projeto)
    {
        $projeto->delete();

        return back()->with('sucesso', 'Projeto movido para a lixeira.');
    }

    public function lixeira()
    {
        return view('painel.projetos.lixeira', [
            'projetos' => Projeto::onlyTrashed()->latest('deleted_at')->paginate(config('instituto.paginacao.painel')),
        ]);
    }

    public function restaurar(int $id)
    {
        Projeto::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('sucesso', 'Projeto restaurado.');
    }

    public function excluirDefinitivamente(int $id)
    {
        Projeto::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('sucesso', 'Projeto excluído definitivamente.');
    }

    public function alternar(Projeto $projeto)
    {
        $projeto->update(['destaque' => ! $projeto->destaque]);

        return response()->json(['ok' => true]);
    }

    protected function validarDados(Request $request): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:200'],
            'resumo' => ['required', 'string', 'max:320'],
            'corpo' => ['required', 'string'],
            'pilar' => ['required', 'in:esporte,educacao,cidadania,transformacao'],
            'imagem_capa_alt' => ['required', 'string', 'max:180'],
            'local' => ['nullable', 'string', 'max:160'],
            'publico_alvo' => ['nullable', 'string', 'max:160'],
            'beneficiados' => ['nullable', 'integer', 'min:0'],
            'periodo_inicio' => ['nullable', 'date'],
            'periodo_fim' => ['nullable', 'date', 'after_or_equal:periodo_inicio'],
            'parceiros' => ['nullable', 'string'],
            'status' => ['required', 'in:ativo,concluido'],
            'destaque' => ['nullable', 'boolean'],
            'ordem' => ['nullable', 'integer'],
            'meta_titulo' => ['nullable', 'string', 'max:70'],
            'meta_descricao' => ['nullable', 'string', 'max:160'],
        ]) + ['destaque' => $request->boolean('destaque'), 'ordem' => $request->input('ordem', 0)];
    }

    protected function processarCapa(Request $request, array &$dados, ProcessadorDeImagem $processador): void
    {
        if (! $request->hasFile('imagem_capa')) {
            unset($dados['imagem_capa']);

            return;
        }

        $nomeBase = Str::slug($dados['titulo']).'-'.Str::random(6);
        $resultado = $processador->processar($request->file('imagem_capa')->getRealPath(), 'projetos/'.now()->format('Y/m'), $nomeBase, 'projeto');
        $dados['imagem_capa'] = $resultado['caminho'];
    }
}
