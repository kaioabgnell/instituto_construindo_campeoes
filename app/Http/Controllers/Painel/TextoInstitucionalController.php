<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\TextoInstitucional;
use App\Services\ProcessadorDeImagem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TextoInstitucionalController extends Controller
{
    protected array $ondeAparece = [
        'home_resumo' => 'Home — seção "Resumo institucional"',
        'home_expansao_interior' => 'Home — destaque "Conselho de Campeões" (dentro do resumo institucional)',
        'sobre_historia' => 'Sobre Nós — seção "História"',
        'missao' => 'Sobre Nós — card de Missão',
        'visao' => 'Sobre Nós — card de Visão',
        'valores' => 'Sobre Nós — card de Valores',
        'pilar_esporte' => 'Home e Sobre Nós — pilar Esporte',
        'pilar_educacao' => 'Home e Sobre Nós — pilar Educação',
        'pilar_cidadania' => 'Home e Sobre Nós — pilar Cidadania',
        'pilar_transformacao' => 'Home e Sobre Nós — pilar Transformação',
        'doe_intro' => 'Página Doe — introdução',
        'doe_impacto' => 'Página Doe — "O que sua doação custeia"',
        'doe_transparencia' => 'Página Doe — "Para onde vai sua doação"',
        'privacidade' => 'Política de Privacidade — corpo completo',
    ];

    public function index()
    {
        return view('painel.textos.index', [
            'textos' => TextoInstitucional::orderBy('ordem')->get(),
            'ondeAparece' => $this->ondeAparece,
        ]);
    }

    public function edit(TextoInstitucional $texto)
    {
        return view('painel.textos.form', ['texto' => $texto, 'ondeAparece' => $this->ondeAparece[$texto->chave] ?? null]);
    }

    public function update(Request $request, TextoInstitucional $texto, ProcessadorDeImagem $processador)
    {
        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:180'],
            'subtitulo' => ['nullable', 'string', 'max:255'],
            'corpo' => ['nullable', 'string'],
            'imagem_alt' => ['nullable', 'string', 'max:180'],
        ]);

        $dados['corpo'] = $dados['corpo'] ? clean($dados['corpo']) : null;

        if ($request->hasFile('imagem')) {
            $nomeBase = Str::slug($texto->chave).'-'.Str::random(6);
            $resultado = $processador->processar($request->file('imagem')->getRealPath(), 'textos', $nomeBase, 'livre');
            $dados['imagem'] = $resultado['caminho'];
        }

        $texto->update($dados);

        return redirect()->route('painel.textos.index')->with('sucesso', 'Texto salvo.');
    }
}
