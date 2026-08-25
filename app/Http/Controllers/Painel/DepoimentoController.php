<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Depoimento;
use App\Services\ProcessadorDeImagem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DepoimentoController extends Controller
{
    public function index()
    {
        return view('painel.depoimentos.index', [
            'depoimentos' => Depoimento::ordenado()->paginate(config('instituto.paginacao.painel')),
        ]);
    }

    public function create()
    {
        return view('painel.depoimentos.form', ['depoimento' => new Depoimento]);
    }

    public function store(Request $request, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarFoto($request, $dados, $processador);

        Depoimento::create($dados);

        return redirect()->route('painel.depoimentos.index')->with('sucesso', 'Depoimento adicionado.');
    }

    public function edit(Depoimento $depoimento)
    {
        return view('painel.depoimentos.form', compact('depoimento'));
    }

    public function update(Request $request, Depoimento $depoimento, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarFoto($request, $dados, $processador);

        $depoimento->update($dados);

        return redirect()->route('painel.depoimentos.index')->with('sucesso', 'Depoimento atualizado.');
    }

    public function destroy(Depoimento $depoimento)
    {
        $depoimento->delete();

        return back()->with('sucesso', 'Depoimento excluído. Esta ação não pode ser desfeita.');
    }

    public function alternar(Depoimento $depoimento)
    {
        $depoimento->update(['ativo' => ! $depoimento->ativo]);

        return response()->json(['ok' => true]);
    }

    protected function validarDados(Request $request): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'papel' => ['required', 'string', 'max:120'],
            'cidade' => ['nullable', 'string', 'max:80'],
            'texto' => ['required', 'string', 'max:600'],
            'foto_alt' => ['nullable', 'string', 'max:180'],
            'ordem' => ['nullable', 'integer'],
            'ativo' => ['nullable', 'boolean'],
        ]) + ['ativo' => $request->boolean('ativo'), 'ordem' => $request->input('ordem', 0)];
    }

    protected function processarFoto(Request $request, array &$dados, ProcessadorDeImagem $processador): void
    {
        if (! $request->hasFile('foto')) {
            unset($dados['foto']);

            return;
        }

        $nomeBase = Str::slug($dados['nome']).'-'.Str::random(6);
        $resultado = $processador->processar($request->file('foto')->getRealPath(), 'depoimentos', $nomeBase, 'pessoa');
        $dados['foto'] = $resultado['caminho'];
    }
}
