<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Configuracao;
use App\Services\GeradorPix;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ConfiguracaoController extends Controller
{
    protected array $grupos = ['contato', 'whatsapp', 'mapa', 'pix', 'redes', 'seo'];

    protected array $rotulosGrupo = [
        'contato' => 'Contato',
        'whatsapp' => 'WhatsApp',
        'mapa' => 'Mapa',
        'pix' => 'PIX e Banco',
        'redes' => 'Redes Sociais',
        'seo' => 'SEO',
    ];

    public function index(Request $request, GeradorPix $pix)
    {
        $grupoAtivo = $request->string('grupo')->value() ?: 'contato';
        abort_unless(in_array($grupoAtivo, $this->grupos), 404);

        $placeholders = Configuracao::whereNotNull('ajuda')->where('ajuda', 'like', '%PLACEHOLDER%')->count();

        return view('painel.configuracoes.index', [
            'campos' => Configuracao::where('grupo', $grupoAtivo)->orderBy('ordem')->get(),
            'grupoAtivo' => $grupoAtivo,
            'grupos' => $this->grupos,
            'rotulosGrupo' => $this->rotulosGrupo,
            'placeholders' => $placeholders,
            'qrCodeSvg' => $grupoAtivo === 'pix' ? $pix->qrCodeSvg() : null,
        ]);
    }

    public function update(Request $request)
    {
        $grupo = $request->input('grupo');
        abort_unless(in_array($grupo, $this->grupos), 404);

        $campos = Configuracao::where('grupo', $grupo)->get();

        foreach ($campos as $campo) {
            $campo->update(['valor' => $request->input($campo->chave)]);
        }

        Cache::forget('configuracoes.todas');
        \App\Services\GeradorPix::limparCache();

        return redirect()->route('painel.configuracoes.index', ['grupo' => $grupo])->with('sucesso', 'Configurações salvas.');
    }
}
