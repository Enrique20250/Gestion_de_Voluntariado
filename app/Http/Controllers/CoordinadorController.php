<?php

namespace App\Http\Controllers;
use App\Models\Actividad;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CoordinadorController extends Controller
{
    public function inicio(): View
    {
        $postulaciones = [
            [
                'voluntario' => 'Juan Pérez',
                'actividad' => 'Limpieza de parques',
                'fecha' => '15/11/2026',
                'estado' => 'Pendiente',
            ],
            [
                'voluntario' => 'María López',
                'actividad' => 'Apoyo comunitario',
                'fecha' => '20/11/2026',
                'estado' => 'Pendiente',
            ],
        ];

        $actividades = Actividad::orderBy('fecha')->get();

        return view('coordinador.inicio', compact('postulaciones', 'actividades'));
    }

    public function guardarActividad(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:1000'],
            'fecha' => ['required', 'date'],
            'ubicacion' => ['required', 'string', 'max:255'],
        ]);

        Actividad::create($datos);

        return redirect()->route('coordinador.inicio')
            ->with('success', 'La actividad se registró correctamente.');
    }
}
