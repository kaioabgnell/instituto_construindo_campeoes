<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        return view('painel.categorias.index', [
            'categorias' => Categoria::ordenado()->withCount('noticias')->paginate(config('instituto.paginacao.painel')),
        ]);
    }

    public function create()
    {
        return view('painel.categorias.form', ['categoria' => new Categoria]);
    }

    public function store(Request $request)
    {
        $dados = $this->validarDados($request);
        Categoria::create($dados);

        return redirect()->route('painel.categorias.index')->with('sucesso', 'Categoria criada.');
    }

    public function edit(Categoria $categoria)
    {
        return view('painel.categorias.form', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $dados = $this->validarDados($request, $categoria->id);
        $categoria->update($dados);

        return redirect()->route('painel.categorias.index')->with('sucesso', 'Categoria atualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->noticias()->exists()) {
            return back()->with('erro', "Esta categoria tem {$categoria->noticias()->count()} notícias vinculadas e não pode ser excluída.");
        }

        $categoria->delete();

        return back()->with('sucesso', 'Categoria excluída.');
    }

    public function alternar(Categoria $categoria)
    {
        $categoria->update(['ativo' => ! $categoria->ativo]);

        return response()->json(['ok' => true]);
    }

    protected function validarDados(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:80'],
            'descricao' => ['nullable', 'string', 'max:255'],
            'ordem' => ['nullable', 'integer'],
            'ativo' => ['nullable', 'boolean'],
        ]) + ['ativo' => $request->boolean('ativo'), 'ordem' => $request->input('ordem', 0)];
    }
}
