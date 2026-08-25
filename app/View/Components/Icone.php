<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Icone extends Component
{
    public function __construct(
        public string $nome,
        public string $classe = 'w-5 h-5',
        public ?string $titulo = null,
    ) {}

    public function render()
    {
        return view('componentes.icone');
    }
}
