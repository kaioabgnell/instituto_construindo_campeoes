<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Botao extends Component
{
    public function __construct(
        public string $variante = 'primario',
        public string $tamanho = 'md',
        public ?string $href = null,
        public string $tipo = 'button',
        public ?string $icone = null,
    ) {}

    public function classes(): string
    {
        $base = 'inline-flex items-center justify-center gap-2 rounded font-util font-semibold
            transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2
            focus-visible:outline-ouro disabled:opacity-50 disabled:pointer-events-none';

        $variantes = [
            'primario' => 'bg-ouro text-azul-faixa hover:bg-ouro-escuro',
            'secundario' => 'border-2 border-azul-faixa text-azul-faixa hover:bg-azul-faixa hover:text-white',
            'fantasma' => 'text-azul-faixa hover:bg-azul-faixa/10',
            'claro' => 'border-2 border-white text-white hover:bg-white hover:text-azul-faixa',
        ];

        $tamanhos = [
            'sm' => 'px-4 py-2 text-sm',
            'md' => 'px-6 py-3 text-sm',
            'lg' => 'px-8 py-4 text-base',
        ];

        return trim($base.' '.($variantes[$this->variante] ?? $variantes['primario']).' '.($tamanhos[$this->tamanho] ?? $tamanhos['md']));
    }

    public function render()
    {
        return view('componentes.botao');
    }
}
