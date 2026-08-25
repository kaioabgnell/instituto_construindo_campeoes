<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ContaController extends Controller
{
    public function index()
    {
        return view('painel.conta');
    }

    public function atualizarSenha(Request $request)
    {
        $request->validate([
            'senha_atual' => ['required', 'current_password'],
            'senha' => ['required', 'confirmed', Password::min(12)->uncompromised()],
        ], [
            'senha_atual.current_password' => 'A senha atual informada está incorreta.',
        ]);

        $usuario = auth()->user();
        $usuario->update([
            'password' => Hash::make($request->senha),
            'senha_alterada_em' => now(),
        ]);

        return back()->with('sucesso', 'Senha atualizada com sucesso.');
    }
}
