<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContatoRequest;
use App\Mail\MensagemDeContato;
use App\Models\Configuracao;
use App\Models\Contato;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContatoController extends Controller
{
    public function index()
    {
        seo()->titulo('Contato')->jsonLd(seo()->breadcrumbJsonLd([
            ['nome' => 'Home', 'url' => route('home')],
            ['nome' => 'Contato'],
        ]));

        return view('site.contato', [
            'assuntos' => [
                'Quero doar', 'Quero ser parceiro', 'Quero inscrever uma criança',
                'Imprensa', 'Trabalhe conosco', 'Outro assunto',
            ],
            'formularioIniciadoEm' => now()->timestamp,
        ]);
    }

    public function store(ContatoRequest $request)
    {
        // Honeypot: campo escondido — se preenchido, é bot. Responde sucesso falso.
        if ($request->filled('site_web')) {
            return back()->with('sucesso', 'Mensagem enviada. Responderemos em até 2 dias úteis.');
        }

        // Time-trap: envio em menos de 3 segundos é suspeito.
        $decorrido = now()->timestamp - (int) $request->input('iniciado_em');
        if ($decorrido < 3) {
            return back()->withErrors(['mensagem' => 'Não foi possível enviar. Tente novamente.'])->withInput();
        }

        $contato = Contato::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'telefone' => $request->telefone,
            'assunto' => $request->assunto,
            'mensagem' => $request->mensagem,
            'consentimento' => true,
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        $emailDestino = Configuracao::valor('contato_email_formulario');

        try {
            if ($emailDestino) {
                Mail::to($emailDestino)->queue(new MensagemDeContato($contato));
            }
        } catch (\Throwable $e) {
            Log::warning('Falha ao enviar e-mail de contato', ['id' => $contato->id, 'erro' => $e->getMessage()]);
            $contato->update(['email_entregue' => false]);
        }

        return back()->with('sucesso', 'Mensagem enviada. Responderemos em até 2 dias úteis.');
    }
}
