<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Cria um usuário padrão para acesso inicial em ambientes de desenvolvimento.
     *
     * @return void
     */
    public function run()
    {
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@capela.local')],
            [
                'name' => env('ADMIN_NAME', 'Administrador'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
            ]
        );
    }
}
