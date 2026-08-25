<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Imagem extends Component
{
    public function __construct(
        public string $caminho,
        public string $alt,
        public int $largura,
        public int $altura,
        public string $classe = '',
        public bool $prioritaria = false,
        public string $sizes = '100vw',
    ) {}

    public function base(): string
    {
        $dir = pathinfo($this->caminho, PATHINFO_DIRNAME);
        $nome = pathinfo($this->caminho, PATHINFO_FILENAME);

        return "/midia/{$dir}/{$nome}";
    }

    public function original(): string
    {
        return "/midia/{$this->caminho}";
    }

    public function render()
    {
        return view('componentes.imagem');
    }
}
