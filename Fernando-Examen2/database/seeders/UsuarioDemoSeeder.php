<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioDemoSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::where('username', 'admin')->first() ?? new User();
        $usuario->forceFill([
            'username' => 'admin',
            'name' => 'Administrador',
            'email' => 'admin@equipos.test',
            'password' => Hash::make('12345678'),
        ])->save();
    }
}
