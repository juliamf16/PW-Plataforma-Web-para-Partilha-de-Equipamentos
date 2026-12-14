<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@lendly.pt',
            'password' => '12345678', // apenas para conseguirmos testar a aplicação
            'age' => 30,
            'type' => 'Admin',
        ]);

        // Cliente
        User::create([
            'name' => 'Cliente Teste',
            'email' => 'cliente@lendly.pt',
            'password' => '12345678', // apenas para conseguirmos testar a aplicação
            'age' => 25,
            'type' => 'Client',
        ]);

        // Mais clientes aleatórios, gerados pela Factory
        User::factory()->count(10)->create();
    }
}
