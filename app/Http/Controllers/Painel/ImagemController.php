<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use App\Models\Galeria;
use App\Models\Imagem;
use App\Models\Noticia;
use App\Models\Projeto;
use App\Services\ProcessadorDeImagem;
use Illuminate\Http\Request;

class ImagemController extends Controller
{
    protected array $mapaModelos = [
        'noticias' => Noticia::class,
        'projetos' => Projeto::class,
        'eventos' => Evento::class,
        'galerias' => Galeria::class,
    ];

    protected array $mapaContexto = [
        'noticias' => 'capa',
        'projetos' => 'projeto',
        'eventos' => 'capa',
        'galerias' => 'livre',
    ];

    public function store(Request $request, string $tipo, int $id, ProcessadorDeImagem $processador)
    {
        abort_unless(isset($this->mapaModelos[$tipo]), 404);

        $modelo = $this->mapaModelos[$tipo]::findOrFail($id);

        $request->validate([
            'imagens' => ['required', 'array'],
            'imagens.*' => ['image', 'mimes:jpeg,jpg,png,webp,avif', 'max:6144'],
            'alts' => ['required', 'array'],
            'alts.*' => ['required', 'string', 'max:180'],
        ], [
            'alts.*.required' => 'Descreva a imagem no campo "Texto alternativo" antes de salvar.',
        ]);

        $ordemAtual = $modelo->imagens()->max('ordem') ?? -1;

        foreach ($request->file('imagens') as $indice => $arquivo) {
            $ordemAtual++;
            $nomeBase = \Illuminate\Support\Str::slug($modelo->titulo ?? $modelo->nome ?? 'imagem').'-'.\Illuminate\Support\Str::random(6);
            $diretorio = "{$tipo}/".now()->format('Y/m');

            $resultado = $processador->processar($arquivo->getRealPath(), $diretorio, $nomeBase, $this->mapaContexto[$tipo]);

            $modelo->imagens()->create([
                'caminho' => $resultado['caminho'],
                'alt' => $request->input("alts.{$indice}"),
                'largura' => $resultado['largura'],
                'altura' => $resultado['altura'],
                'ordem' => $ordemAtual,
            ]);
        }

        return back()->with('sucesso', 'Imagens adicionadas.');
    }

    public function destroy(Imagem $imagem, ProcessadorDeImagem $processador)
    {
        $processador->excluirVariantes($imagem->caminho);
        $imagem->delete();

        return back()->with('sucesso', 'Imagem removida.');
    }

    public function reordenar(Request $request)
    {
        $dados = $request->validate(['ids' => ['required', 'array']]);

        foreach ($dados['ids'] as $ordem => $id) {
            Imagem::where('id', $id)->update(['ordem' => $ordem]);
        }

        return response()->json(['ok' => true]);
    }
}
