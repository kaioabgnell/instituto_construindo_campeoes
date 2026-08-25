<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@institutoconstruindocampeoes.com.br'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin@123'),
                'senha_alterada_em' => null,
            ]
        );
    }
}
