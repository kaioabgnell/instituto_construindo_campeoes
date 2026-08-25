<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProcessadorDeImagem
{
    protected ImageManager $manager;

    protected array $larguras = [400, 800, 1200, 1600];

    protected array $proporcoes = [
        'capa' => 16 / 9,
        'pilar' => 4 / 5,
        'projeto' => 21 / 9,
        'pessoa' => 1 / 1,
        'livre' => null,
    ];

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver);
    }

    /**
     * Processa um upload: corrige orientação, remove EXIF, recorta na
     * proporção do contexto e gera as variantes AVIF/WebP/JPEG.
     *
     * @return array{caminho: string, largura: int, altura: int}
     */
    public function processar(string $caminhoAbsolutoOrigem, string $diretorioDestino, string $nomeBase, string $contexto = 'livre'): array
    {
        ini_set('memory_limit', '512M');

        $imagem = $this->manager->read($caminhoAbsolutoOrigem);

        $proporcao = $this->proporcoes[$contexto] ?? null;

        if ($proporcao) {
            [$larguraAlvo, $alturaAlvo] = $this->dimensoesParaProporcao($imagem->width(), $proporcao);
            $imagem->cover($larguraAlvo, $alturaAlvo);
        }

        $larguraOriginal = $imagem->width();
        $alturaOriginal = $imagem->height();

        Storage::disk('public')->makeDirectory($diretorioDestino);
        $caminhoRelativo = "{$diretorioDestino}/{$nomeBase}.jpg";
        $imagem->toJpeg(quality: 85)->save(Storage::disk('public')->path($caminhoRelativo));

        foreach ($this->larguras as $largura) {
            if ($largura > $larguraOriginal) {
                continue;
            }

            $redimensionada = clone $imagem;
            $redimensionada->scale(width: $largura);

            $redimensionada->toJpeg(quality: 82)
                ->save(Storage::disk('public')->path("{$diretorioDestino}/{$nomeBase}-{$largura}.jpg"));

            $redimensionada->toWebp(quality: 78)
                ->save(Storage::disk('public')->path("{$diretorioDestino}/{$nomeBase}-{$largura}.webp"));

            if (function_exists('imageavif')) {
                $redimensionada->toAvif(quality: 50)
                    ->save(Storage::disk('public')->path("{$diretorioDestino}/{$nomeBase}-{$largura}.avif"));
            }
        }

        return [
            'caminho' => $caminhoRelativo,
            'largura' => $larguraOriginal,
            'altura' => $alturaOriginal,
        ];
    }

    public function excluirVariantes(string $caminhoRelativo): void
    {
        $diretorio = pathinfo($caminhoRelativo, PATHINFO_DIRNAME);
        $nomeBase = pathinfo($caminhoRelativo, PATHINFO_FILENAME);

        foreach (Storage::disk('public')->files($diretorio) as $arquivo) {
            if (str_starts_with(pathinfo($arquivo, PATHINFO_FILENAME), $nomeBase)) {
                Storage::disk('public')->delete($arquivo);
            }
        }
    }

    protected function dimensoesParaProporcao(int $larguraOriginal, float $proporcao): array
    {
        $largura = $larguraOriginal;
        $altura = (int) round($largura / $proporcao);

        return [$largura, $altura];
    }
}
