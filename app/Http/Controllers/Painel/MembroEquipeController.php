<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\MembroEquipe;
use App\Services\ProcessadorDeImagem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MembroEquipeController extends Controller
{
    public function index()
    {
        return view('painel.equipe.index', [
            'membros' => MembroEquipe::orderBy('tipo')->orderBy('ordem')->paginate(config('instituto.paginacao.painel')),
        ]);
    }

    public function create()
    {
        return view('painel.equipe.form', ['membro' => new MembroEquipe]);
    }

    public function store(Request $request, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarFoto($request, $dados, $processador);

        MembroEquipe::create($dados);

        return redirect()->route('painel.equipe.index')->with('sucesso', 'Membro adicionado.');
    }

    public function edit(MembroEquipe $membro)
    {
        return view('painel.equipe.form', compact('membro'));
    }

    public function update(Request $request, MembroEquipe $membro, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarFoto($request, $dados, $processador);

        $membro->update($dados);

        return redirect()->route('painel.equipe.index')->with('sucesso', 'Membro atualizado.');
    }

    public function destroy(MembroEquipe $membro)
    {
        $membro->delete();

        return back()->with('sucesso', 'Membro excluído. Esta ação não pode ser desfeita.');
    }

    public function alternar(MembroEquipe $membro)
    {
        $membro->update(['ativo' => ! $membro->ativo]);

        return response()->json(['ok' => true]);
    }

    protected function validarDados(Request $request): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:140'],
            'cargo' => ['required', 'string', 'max:140'],
            'tipo' => ['required', 'in:diretoria,equipe,conselho'],
            'bio' => ['nullable', 'string'],
            'foto_alt' => ['nullable', 'string', 'max:180'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'linkedin' => ['nullable', 'string', 'max:255'],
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
        $resultado = $processador->processar($request->file('foto')->getRealPath(), 'equipe', $nomeBase, 'pessoa');
        $dados['foto'] = $resultado['caminho'];
    }
}
