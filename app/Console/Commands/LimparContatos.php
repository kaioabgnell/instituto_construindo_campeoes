<?php

namespace App\Console\Commands;

use App\Models\Contato;
use Illuminate\Console\Command;

class LimparContatos extends Command
{
    protected $signature = 'contatos:limpar';

    protected $description = 'Remove mensagens de contato com mais de 24 meses (retenção LGPD, spec 07 §2)';

    public function handle(): int
    {
        $meses = config('instituto.lgpd.retencao_contatos_meses');
        $limite = now()->subMonths($meses);

        $total = Contato::where('created_at', '<', $limite)->count();
        Contato::where('created_at', '<', $limite)->delete();

        $this->info("{$total} mensagem(ns) com mais de {$meses} meses removida(s).");

        return self::SUCCESS;
    }
}
