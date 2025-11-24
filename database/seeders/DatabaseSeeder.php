<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario administrador
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@inventario.com',
            'role' => 'administrador',
        ]);

        // Crear usuario operario
        User::factory()->create([
            'name' => 'Operario',
            'email' => 'operario@inventario.com',
            'role' => 'operario',
        ]);
    }
}
