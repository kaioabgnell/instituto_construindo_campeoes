<?php

namespace App\Mail;

use App\Models\Contato;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MensagemDeContato extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Contato $contato)
    {
        $this->replyTo($contato->email, $contato->nome);
    }

    public function build()
    {
        return $this->subject("Contato pelo site: {$this->contato->assunto}")
            ->view('emails.contato');
    }
}
