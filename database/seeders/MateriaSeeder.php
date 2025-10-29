<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Materia;
use Illuminate\Database\Seeder;

class MateriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Materia::create(['nombre' => 'Matemáticas']);
        Materia::create(['nombre' => 'Lenguaje y Literatura']);
        Materia::create(['nombre' => 'Ciencias Naturales']);
        Materia::create(['nombre' => 'Estudios Sociales']);
    }
}
