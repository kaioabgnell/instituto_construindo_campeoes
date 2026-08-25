<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Noticia;
use App\Services\ProcessadorDeImagem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NoticiaController extends Controller
{
    public function index(Request $request)
    {
        $query = Noticia::with('categoria');

        if ($busca = $request->string('busca')->value()) {
            $query->where('titulo', 'like', "%{$busca}%");
        }
        if ($categoria = $request->integer('categoria')) {
            $query->where('categoria_id', $categoria);
        }
        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        return view('painel.noticias.index', [
            'noticias' => $query->latest('publicado_em')->paginate(config('instituto.paginacao.painel'))->withQueryString(),
            'categorias' => Categoria::ordenado()->get(),
        ]);
    }

    public function create()
    {
        return view('painel.noticias.form', ['noticia' => new Noticia, 'categorias' => Categoria::ativo()->ordenado()->get()]);
    }

    public function store(Request $request, ProcessadorDeImagem $processador)
    {
        $request->validate(['imagem_capa' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:6144']]);

        $dados = $this->validarDados($request);
        $this->processarCapa($request, $dados, $processador);

        Noticia::create($dados);

        return redirect()->route('painel.noticias.index')->with('sucesso', 'Notícia salva.');
    }

    public function edit(Noticia $noticia)
    {
        return view('painel.noticias.form', [
            'noticia' => $noticia->load('imagens'),
            'categorias' => Categoria::ativo()->ordenado()->get(),
        ]);
    }

    public function update(Request $request, Noticia $noticia, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarCapa($request, $dados, $processador);

        $noticia->update($dados);

        return redirect()->route('painel.noticias.index')->with('sucesso', 'Notícia atualizada.');
    }

    public function destroy(Noticia $noticia)
    {
        $noticia->delete();

        return back()->with('sucesso', 'Notícia movida para a lixeira.');
    }

    public function lixeira()
    {
        return view('painel.noticias.lixeira', [
            'noticias' => Noticia::onlyTrashed()->with('categoria')->latest('deleted_at')->paginate(config('instituto.paginacao.painel')),
        ]);
    }

    public function restaurar(int $id)
    {
        Noticia::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('sucesso', 'Notícia restaurada.');
    }

    public function excluirDefinitivamente(int $id)
    {
        Noticia::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('sucesso', 'Notícia excluída definitivamente.');
    }

    public function alternar(Noticia $noticia)
    {
        $noticia->update(['destaque' => ! $noticia->destaque]);

        return response()->json(['ok' => true]);
    }

    protected function validarDados(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'categoria_id' => ['required', 'exists:categorias,id'],
            'titulo' => ['required', 'string', 'max:200'],
            'resumo' => ['required', 'string', 'max:320'],
            'corpo' => ['required', 'string'],
            'imagem_capa_alt' => ['required', 'string', 'max:180'],
            'autor' => ['nullable', 'string', 'max:120'],
            'publicado_em' => ['required', 'date'],
            'status' => ['required', 'in:rascunho,publicado'],
            'destaque' => ['nullable', 'boolean'],
            'meta_titulo' => ['nullable', 'string', 'max:70'],
            'meta_descricao' => ['nullable', 'string', 'max:160'],
        ], [
            'imagem_capa_alt.required' => 'Descreva a imagem no campo "Texto alternativo" antes de salvar.',
        ]) + ['destaque' => $request->boolean('destaque'), 'autor' => $request->input('autor') ?: 'Instituto Construindo Campeões'];
    }

    protected function processarCapa(Request $request, array &$dados, ProcessadorDeImagem $processador): void
    {
        if (! $request->hasFile('imagem_capa')) {
            unset($dados['imagem_capa']);

            return;
        }

        $nomeBase = Str::slug($dados['titulo']).'-'.Str::random(6);
        $resultado = $processador->processar($request->file('imagem_capa')->getRealPath(), 'noticias/'.now()->format('Y/m'), $nomeBase, 'capa');
        $dados['imagem_capa'] = $resultado['caminho'];
    }
}
