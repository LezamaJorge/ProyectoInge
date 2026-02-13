<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pais;
class PaisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear algunos países
        Pais::create([
            'nombre' => 'Argentina',
        ]);

        Pais::create([
            'nombre' => 'Brasil',
        ]);

        Pais::create([
            'nombre' => 'Chile',
        ]);
    }
}
