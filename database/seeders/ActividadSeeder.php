<?php

namespace Database\Seeders;
use App\Models\Actividad;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActividadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          Actividad::create([
            'nombre' => 'Limpieza de parques',
            'descripcion' => 'Jornada de limpieza y cuidado de áreas verdes.',
            'fecha' => '2026-11-15',
            'ubicacion' => 'Huánuco',
            'estado' => 'Disponible',
        ]);
        Actividad::create([
            'nombre' => 'Apoyo comunitario',
            'descripcion' => 'Apoyo en actividades para la comunidad.',
            'fecha' => '2026-11-20',
            'ubicacion' => 'Amarilis',
            'estado' => 'Disponible',
        ]);
        Actividad::create([
            'nombre' => 'Reforestación',
            'descripcion' => 'Plantación de árboles en espacios comunitarios.',
            'fecha' => '2026-11-25',
            'ubicacion' => 'Pillco Marca',
            'estado' => 'Disponible',
        ]);
    }
}
