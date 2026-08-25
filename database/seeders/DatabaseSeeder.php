<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UsuarioAdminSeeder::class,
            ConfiguracaoSeeder::class,
            TextoInstitucionalSeeder::class,
            CategoriaSeeder::class,
            TipoEventoSeeder::class,
            NumeroImpactoSeeder::class,
            ConteudoDemoSeeder::class,
        ]);
    }
}
