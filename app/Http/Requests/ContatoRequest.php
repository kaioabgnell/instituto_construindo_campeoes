<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContatoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:3', 'max:140', 'regex:/^[^0-9]+$/u'],
            'email' => ['required', 'email:rfc,dns', 'max:160'],
            'telefone' => ['nullable', 'string', 'max:24'],
            'assunto' => ['required', 'string', 'max:160'],
            'mensagem' => ['required', 'string', 'min:10', 'max:2000'],
            'consentimento' => ['accepted'],
            'site_web' => ['prohibited'],
            'iniciado_em' => ['required', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Informe seu nome.',
            'nome.regex' => 'O nome não pode conter números.',
            'email.required' => 'Informe um e-mail válido.',
            'email.email' => 'Este e-mail parece incompleto. Confira se falta algo depois do @.',
            'assunto.required' => 'Selecione um assunto.',
            'mensagem.required' => 'Escreva sua mensagem.',
            'mensagem.min' => 'Escreva ao menos 10 caracteres para entendermos seu contato.',
            'consentimento.accepted' => 'É preciso aceitar a Política de Privacidade para enviar.',
        ];
    }
}
