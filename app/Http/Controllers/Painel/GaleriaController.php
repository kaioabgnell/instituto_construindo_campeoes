<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Galeria;
use Illuminate\Http\Request;

class GaleriaController extends Controller
{
    public function index()
    {
        return view('painel.galerias.index', [
            'galerias' => Galeria::ordenado()->withCount('imagens')->paginate(config('instituto.paginacao.painel')),
        ]);
    }

    public function create()
    {
        return view('painel.galerias.form', ['galeria' => new Galeria]);
    }

    public function store(Request $request)
    {
        Galeria::create($this->validarDados($request));

        return redirect()->route('painel.galerias.index')->with('sucesso', 'Galeria criada.');
    }

    public function edit(Galeria $galeria)
    {
        return view('painel.galerias.form', ['galeria' => $galeria->load('imagens')]);
    }

    public function update(Request $request, Galeria $galeria)
    {
        $galeria->update($this->validarDados($request));

        return redirect()->route('painel.galerias.index')->with('sucesso', 'Galeria atualizada.');
    }

    public function destroy(Galeria $galeria)
    {
        $galeria->delete();

        return back()->with('sucesso', 'Galeria excluída. Esta ação não pode ser desfeita.');
    }

    public function alternar(Galeria $galeria)
    {
        $galeria->update(['ativo' => ! $galeria->ativo]);

        return response()->json(['ok' => true]);
    }

    protected function validarDados(Request $request): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:160'],
            'descricao' => ['nullable', 'string', 'max:255'],
            'contexto' => ['required', 'in:sobre,geral'],
            'ordem' => ['nullable', 'integer'],
            'ativo' => ['nullable', 'boolean'],
        ]) + ['ativo' => $request->boolean('ativo'), 'ordem' => $request->input('ordem', 0)];
    }
}
