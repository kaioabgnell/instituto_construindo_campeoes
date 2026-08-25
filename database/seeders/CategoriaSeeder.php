<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $nomes = ['Institucional', 'Esporte', 'Educação', 'Cidadania', 'Eventos', 'Parcerias'];

        foreach ($nomes as $ordem => $nome) {
            $categoria = new Categoria(['nome' => $nome, 'ordem' => $ordem, 'ativo' => true]);
            $categoria->slug = $categoria->transliterarSlug($nome);
            $categoria->save();
        }
    }
}
