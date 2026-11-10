<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CoordinadorController extends Controller
{
     public function inicio()
    {
        $postulaciones = [
            [
                'voluntario' => 'Juan Pérez',
                'actividad' => 'Limpieza de parques',
                'fecha' => '15/11/2026',
                'estado' => 'Pendiente'
            ],
            [
                'voluntario' => 'María López',
                'actividad' => 'Apoyo comunitario',
                'fecha' => '20/11/2026',
                'estado' => 'Pendiente'
            ],
        ];

        return view('coordinador.inicio', compact('postulaciones'));
    }
}
