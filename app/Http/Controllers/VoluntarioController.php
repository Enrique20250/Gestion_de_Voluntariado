<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VoluntarioController extends Controller
{
     public function inicio()
    {
        $actividades = [
            [
                'nombre' => 'Limpieza de parques',
                'fecha' => '15/11/2026',
                'ubicacion' => 'Huánuco',
                'estado' => 'Disponible'
            ],
            [
                'nombre' => 'Apoyo comunitario',
                'fecha' => '20/11/2026',
                'ubicacion' => 'Amarilis',
                'estado' => 'Disponible'
            ],
        ];

        return view('voluntario.inicio', compact('actividades'));
    }
}
