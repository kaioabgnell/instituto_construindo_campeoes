<?php

namespace Database\Seeders;

use App\Models\TipoEvento;
use Illuminate\Database\Seeder;

class TipoEventoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            ['nome' => 'Competição', 'icone' => 'trophy'],
            ['nome' => 'Festival', 'icone' => 'users'],
            ['nome' => 'Oficina', 'icone' => 'graduation-cap'],
            ['nome' => 'Formação', 'icone' => 'graduation-cap'],
            ['nome' => 'Evento Cultural', 'icone' => 'images'],
            ['nome' => 'Ação Social', 'icone' => 'hand-holding-heart'],
        ];

        foreach ($tipos as $ordem => $tipo) {
            $modelo = new TipoEvento($tipo + ['ordem' => $ordem, 'ativo' => true]);
            $modelo->slug = $modelo->transliterarSlug($tipo['nome']);
            $modelo->save();
        }
    }
}
