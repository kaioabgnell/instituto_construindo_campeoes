<?php

namespace Database\Seeders;

use App\Models\NumeroImpacto;
use Illuminate\Database\Seeder;

class NumeroImpactoSeeder extends Seeder
{
    public function run(): void
    {
        $numeros = [
            ['valor' => 1200, 'prefixo' => '+', 'sufixo' => null, 'rotulo' => 'Crianças e jovens atendidos', 'icone' => 'users'],
            ['valor' => 14, 'prefixo' => null, 'sufixo' => null, 'rotulo' => 'Projetos realizados', 'icone' => 'diagram-project'],
            ['valor' => 8, 'prefixo' => null, 'sufixo' => null, 'rotulo' => 'Municípios goianos alcançados', 'icone' => 'location-dot'],
            ['valor' => 10, 'prefixo' => null, 'sufixo' => 'anos', 'rotulo' => 'De atuação em Goiás', 'icone' => 'trophy'],
        ];

        foreach ($numeros as $ordem => $numero) {
            NumeroImpacto::create($numero + ['ordem' => $ordem, 'ativo' => true]);
        }
    }
}
