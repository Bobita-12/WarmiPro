<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear o actualizar usuario admin
        Usuario::updateOrCreate(
            ['correo' => 'admin@gmail.com'],
            [
                'dni' => '12345678',
                'nombres' => 'Admin',
                'apellidos' => 'Usuario',
                'correo' => 'admin@gmail.com',
                'telefono' => '987654321',
                'sexo' => 'Femenino',
                'pin_hash' => Hash::make('123456'),
                'id_role' => 3, // Admin
                'id_estado' => 1, // Activo
            ]
        );

        $this->command->info('Usuario admin creado correctamente: admin@gmail.com / PIN: 123456');
    }
}
