<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class OtimizarMidia extends Command
{
    protected $signature = 'midia:otimizar';

    protected $description = 'Reencoda o vídeo do hero e gera as variantes das fotos e logos a partir de docs/imgs/';

    protected string $origem;

    protected string $destinoVideo;

    protected string $destinoImg;

    public function handle(): int
    {
        ini_set('memory_limit', '512M');

        $this->origem = base_path('docs/imgs');
        $this->destinoVideo = public_path('estaticos/video');
        $this->destinoImg = public_path('estaticos/img');

        File::ensureDirectoryExists($this->destinoVideo);
        File::ensureDirectoryExists($this->destinoImg.'/pilares');

        if (! $this->comandoDisponivel('ffmpeg')) {
            $this->error('ffmpeg não encontrado no PATH. Instale-o para processar vídeo e pôster.');

            return self::FAILURE;
        }

        $this->processarVideo();
        $this->processarLogos();
        $this->processarFotosPilares();
        $this->gerarImagemOgPadrao();

        $this->info('Mídia otimizada em public/estaticos/.');

        return self::SUCCESS;
    }

    protected function processarVideo(): void
    {
        $origem = "{$this->origem}/0827.mp4";

        if (! File::exists($origem)) {
            $this->warn('0827.mp4 não encontrado em docs/imgs — pulando.');

            return;
        }

        $this->info('Reencodando vídeo do hero (MP4 + WebM + pôster)…');

        $this->rodar([
            'ffmpeg', '-y', '-v', 'error', '-i', $origem, '-an',
            '-c:v', 'libx264', '-profile:v', 'high', '-level', '4.0', '-crf', '28', '-preset', 'slow',
            '-pix_fmt', 'yuv420p', '-vf', 'scale=1280:-2', '-movflags', '+faststart',
            "{$this->destinoVideo}/home-hero.mp4",
        ]);

        $this->rodar([
            'ffmpeg', '-y', '-v', 'error', '-i', $origem, '-an',
            '-c:v', 'libvpx-vp9', '-crf', '36', '-b:v', '0', '-row-mt', '1', '-vf', 'scale=1280:-2',
            "{$this->destinoVideo}/home-hero.webm",
        ]);

        $this->rodar([
            'ffmpeg', '-y', '-v', 'error', '-ss', '2.5', '-i', $origem, '-frames:v', '1', '-q:v', '2',
            '-vf', 'scale=1280:-2',
            "{$this->destinoImg}/hero-poster.jpg",
        ]);

        if ($this->comandoDisponivel('cwebp')) {
            $this->rodar(['cwebp', '-quiet', '-q', '80', "{$this->destinoImg}/hero-poster.jpg", '-o', "{$this->destinoImg}/hero-poster.webp"]);
        }

        if ($this->comandoDisponivel('ffmpeg')) {
            $this->rodar([
                'ffmpeg', '-y', '-v', 'error', '-i', "{$this->destinoImg}/hero-poster.jpg",
                '-c:v', 'libaom-av1', '-crf', '32', '-b:v', '0', '-still-picture', '1',
                "{$this->destinoImg}/hero-poster.avif",
            ], falhaSilenciosa: true);
        }
    }

    protected function processarLogos(): void
    {
        $this->info('Gerando variantes das logos…');

        $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver);

        $horizontal = "{$this->origem}/logo_horizontal-header.png";
        if (File::exists($horizontal)) {
            $img = $manager->read($horizontal)->scale(width: 336);
            $img->toWebp(quality: 90)->save("{$this->destinoImg}/logo-horizontal.webp");
            $img->toPng()->save("{$this->destinoImg}/logo-horizontal.png");
        }

        $quadrada = "{$this->origem}/logo_quadrada.png";
        if (File::exists($quadrada)) {
            $img = $manager->read($quadrada);

            (clone $img)->scale(width: 240)->toWebp(quality: 90)->save("{$this->destinoImg}/logo-quadrada.webp");
            (clone $img)->cover(180, 180)->toPng()->save(public_path('apple-touch-icon.png'));
            (clone $img)->cover(192, 192)->toPng()->save(public_path('icon-192.png'));
            (clone $img)->cover(512, 512)->toPng()->save(public_path('icon-512.png'));

            $favicon32 = clone $img; $favicon32->cover(32, 32);
            $favicon32->toPng()->save(public_path('favicon.png'));
        }
    }

    protected function processarFotosPilares(): void
    {
        $this->info('Gerando variantes das fotos dos pilares…');

        $mapa = [
            'pexels-nguyendesigner-36871480.jpg' => 'esporte',
            'pexels-tobitnazar-3087286.jpg' => 'educacao',
            'pexels-samuel-willian-1842480979-28969757.jpg' => 'cidadania',
            'pexels-tosin-olowoleni-2148141635-30043532.jpg' => 'transformacao',
        ];

        foreach ($mapa as $arquivo => $pilar) {
            $origem = "{$this->origem}/{$arquivo}";

            if (! File::exists($origem)) {
                $this->warn("{$arquivo} não encontrado — pulando pilar {$pilar}.");

                continue;
            }

            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver);
            $img = $manager->read($origem)->cover(1200, 1500);

            File::ensureDirectoryExists(public_path('estaticos/img/pilares'));
            $img->toJpeg(quality: 84)->save(public_path("estaticos/img/pilares/{$pilar}.jpg"));
            $img->toWebp(quality: 78)->save(public_path("estaticos/img/pilares/{$pilar}.webp"));

            if (function_exists('imageavif')) {
                $img->toAvif(quality: 50)->save(public_path("estaticos/img/pilares/{$pilar}.avif"));
            }

            $img->scale(width: 40)->toWebp(quality: 40)->save(public_path("estaticos/img/pilares/{$pilar}-blur.webp"));
        }
    }

    protected function gerarImagemOgPadrao(): void
    {
        $logo = "{$this->origem}/logo_quadrada.png";

        if (! File::exists($logo)) {
            return;
        }

        $this->info('Gerando imagem OG padrão (1200×630)…');

        $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver);

        $fundo = $manager->create(1200, 630)->fill('#F6F7F9');
        $marca = $manager->read($logo)->scale(height: 480);

        $x = (int) ((1200 - $marca->width()) / 2);
        $y = (int) ((630 - $marca->height()) / 2);

        $fundo->place($marca, 'top-left', $x, $y);
        $fundo->toJpeg(quality: 85)->save(public_path('estaticos/img/og-padrao.jpg'));
    }

    protected function comandoDisponivel(string $comando): bool
    {
        $processo = Process::fromShellCommandline("command -v {$comando}");
        $processo->run();

        return $processo->isSuccessful();
    }

    protected function rodar(array $comando, bool $falhaSilenciosa = false): void
    {
        $processo = new Process($comando);
        $processo->setTimeout(300);
        $processo->run();

        if (! $processo->isSuccessful() && ! $falhaSilenciosa) {
            $this->warn('Falhou: '.implode(' ', $comando));
            $this->line($processo->getErrorOutput());
        }
    }
}
