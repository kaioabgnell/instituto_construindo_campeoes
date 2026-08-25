<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class GerarSitemap extends Command
{
    protected $signature = 'sitemap:limpar-cache';

    protected $description = 'Invalida o cache do sitemap.xml (regenerado sob demanda na próxima visita)';

    public function handle(): int
    {
        Cache::forget('sitemap.xml');
        $this->info('Cache do sitemap invalidado.');

        return self::SUCCESS;
    }
}
