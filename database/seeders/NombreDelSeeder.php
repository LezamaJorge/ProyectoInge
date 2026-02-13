<?php

namespace Database\Seeders;

use App\Models\Persona;
use App\Models\Estudiante;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NombreDelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear algunas personas primero
        $persona1 = Persona::create([
            'nombre' => 'Juan',
            'apellido' => 'Pérez',
            'dni' => '12345678',
            'email' => 'juan@example.com',
            'fecha_nacimiento' => '2000-01-01',
        ]);

        $persona2 = Persona::create([
            'nombre' => 'María',
            'apellido' => 'Gómez',
            'dni' => '87654321',
            'email' => 'maria@example.com',
            'fecha_nacimiento' => '2000-01-01',
        ]);

        // Crear estudiantes asociados a esas personas
        Estudiante::create([
            'cuenta' => 'EST001',
            'id_persona' => $persona1->id,
        ]);

        Estudiante::create([
            'cuenta' => 'EST002',
            'id_persona' => $persona2->id,
        ]);
    }
}
