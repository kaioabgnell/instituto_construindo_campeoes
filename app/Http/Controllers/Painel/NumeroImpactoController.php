<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\NumeroImpacto;
use Illuminate\Http\Request;

class NumeroImpactoController extends Controller
{
    protected array $iconesDisponiveis = [
        'users', 'diagram-project', 'location-dot', 'trophy', 'graduation-cap',
        'futbol', 'hand-holding-heart', 'heart', 'seedling', 'shield-halved',
    ];

    public function index()
    {
        return view('painel.numeros-impacto.index', [
            'numeros' => NumeroImpacto::ordenado()->get(),
        ]);
    }

    public function create()
    {
        return view('painel.numeros-impacto.form', ['numero' => new NumeroImpacto, 'icones' => $this->iconesDisponiveis]);
    }

    public function store(Request $request)
    {
        NumeroImpacto::create($this->validarDados($request));

        return redirect()->route('painel.numeros-impacto.index')->with('sucesso', 'Número adicionado.');
    }

    public function edit(NumeroImpacto $numeros_impacto)
    {
        return view('painel.numeros-impacto.form', ['numero' => $numeros_impacto, 'icones' => $this->iconesDisponiveis]);
    }

    public function update(Request $request, NumeroImpacto $numeros_impacto)
    {
        $numeros_impacto->update($this->validarDados($request));

        return redirect()->route('painel.numeros-impacto.index')->with('sucesso', 'Número atualizado.');
    }

    public function destroy(NumeroImpacto $numeros_impacto)
    {
        $numeros_impacto->delete();

        return back()->with('sucesso', 'Número excluído. Esta ação não pode ser desfeita.');
    }

    public function alternar(NumeroImpacto $numeros_impacto)
    {
        $numeros_impacto->update(['ativo' => ! $numeros_impacto->ativo]);

        return response()->json(['ok' => true]);
    }

    protected function validarDados(Request $request): array
    {
        return $request->validate([
            'valor' => ['required', 'integer', 'min:0'],
            'prefixo' => ['nullable', 'string', 'max:6'],
            'sufixo' => ['nullable', 'string', 'max:12'],
            'rotulo' => ['required', 'string', 'max:80'],
            'icone' => ['required', 'string', 'in:'.implode(',', $this->iconesDisponiveis)],
            'ordem' => ['nullable', 'integer'],
            'ativo' => ['nullable', 'boolean'],
        ]) + ['ativo' => $request->boolean('ativo'), 'ordem' => $request->input('ordem', 0)];
    }
}
