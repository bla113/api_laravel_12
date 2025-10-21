<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear 10 usuarios de prueba
        User::factory(10)->create();

        // También crear un usuario administrador con datos específicos
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@ejemplo.com',
            'password' => bcrypt('admin123'),
        ]);
    }
}
