<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><title>Nova mensagem de contato</title></head>
<body style="font-family: Arial, sans-serif; color: #16202E; max-width: 560px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #042D5F;">Nova mensagem pelo site</h2>
    <p><strong>Nome:</strong> {{ $contato->nome }}</p>
    <p><strong>E-mail:</strong> {{ $contato->email }}</p>
    @if($contato->telefone)<p><strong>Telefone:</strong> {{ $contato->telefone }}</p>@endif
    <p><strong>Assunto:</strong> {{ $contato->assunto }}</p>
    <p><strong>Mensagem:</strong></p>
    <p style="white-space: pre-wrap; border-left: 3px solid #FEBC03; padding-left: 12px;">{{ $contato->mensagem }}</p>
    <hr style="border: none; border-top: 1px solid #E3E7EC; margin: 24px 0;">
    <p style="font-size: 12px; color: #5A6675;">Enviado pelo formulário de contato em {{ $contato->created_at->format('d/m/Y H:i') }}.</p>
</body>
</html>
