<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\ProcessadorDeImagem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        return view('painel.banners.index', [
            'banners' => Banner::ordenado()->paginate(config('instituto.paginacao.painel')),
        ]);
    }

    public function create()
    {
        return view('painel.banners.form', ['banner' => new Banner]);
    }

    public function store(Request $request, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarUploads($request, $dados, $processador);

        Banner::create($dados);

        return redirect()->route('painel.banners.index')->with('sucesso', 'Banner criado.');
    }

    public function edit(Banner $banner)
    {
        return view('painel.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner, ProcessadorDeImagem $processador)
    {
        $dados = $this->validarDados($request);
        $this->processarUploads($request, $dados, $processador);

        $banner->update($dados);

        return redirect()->route('painel.banners.index')->with('sucesso', 'Banner atualizado.');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();

        return back()->with('sucesso', 'Banner excluído. Esta ação não pode ser desfeita.');
    }

    public function alternar(Banner $banner)
    {
        $banner->update(['ativo' => ! $banner->ativo]);

        return response()->json(['ok' => true]);
    }

    protected function validarDados(Request $request): array
    {
        return $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:60'],
            'titulo' => ['required', 'string', 'max:160'],
            'subtitulo' => ['nullable', 'string', 'max:300'],
            'tipo' => ['required', 'in:video,imagem'],
            'imagem' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:6144'],
            'imagem_alt' => ['nullable', 'string', 'max:180'],
            'video' => ['nullable', 'file', 'mimes:mp4', 'max:20480'],
            'video_webm' => ['nullable', 'file', 'mimes:webm', 'max:20480'],
            'poster' => ['nullable', 'image', 'max:6144'],
            'cta_rotulo' => ['nullable', 'string', 'max:40'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'cta2_rotulo' => ['nullable', 'string', 'max:40'],
            'cta2_url' => ['nullable', 'string', 'max:255'],
            'ordem' => ['nullable', 'integer'],
            'ativo' => ['nullable', 'boolean'],
            'publicado_de' => ['nullable', 'date'],
            'publicado_ate' => ['nullable', 'date', 'after_or_equal:publicado_de'],
        ]) + ['ativo' => $request->boolean('ativo'), 'ordem' => $request->input('ordem', 0)];
    }

    protected function processarUploads(Request $request, array &$dados, ProcessadorDeImagem $processador): void
    {
        $nomeBase = Str::slug($dados['titulo']).'-'.Str::random(6);
        $diretorio = 'banners/'.now()->format('Y/m');

        if ($request->hasFile('imagem')) {
            $resultado = $processador->processar($request->file('imagem')->getRealPath(), $diretorio, $nomeBase, 'capa');
            $dados['imagem'] = $resultado['caminho'];
        } else {
            unset($dados['imagem']);
        }

        foreach (['video', 'video_webm', 'poster'] as $campo) {
            if ($request->hasFile($campo)) {
                $dados[$campo] = $request->file($campo)->store($diretorio, 'public');
            } else {
                unset($dados[$campo]);
            }
        }
    }
}
