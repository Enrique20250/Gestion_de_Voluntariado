<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Inscripcion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CoordinadorController extends Controller
{
    public function inicio(): View
    {
        $postulaciones = Inscripcion::with(['usuario', 'actividad'])
            ->orderBy('created_at', 'desc')
            ->get();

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
            'perfil' => ['required', 'string', 'max:1000'],
        ]);

        Actividad::create($datos);

        return redirect()->route('coordinador.inicio')
            ->with('success', 'La actividad se registró correctamente.');
    }

    public function actualizarEstado(Request $request, Inscripcion $inscripcion): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:Aprobada,Rechazada'],
        ]);

        $inscripcion->update($datos);

        return redirect()->route('coordinador.inicio')
            ->with('success', 'El estado de la inscripción se actualizó correctamente.');
    }

    public function actualizarAsistencia(Request $request, Inscripcion $inscripcion): RedirectResponse
    {
        $datos = $request->validate([
            'asistencia' => ['required', 'boolean'],
        ]);

        $inscripcion->update($datos);

        return redirect()->route('coordinador.inicio')
            ->with('success', 'La asistencia se registró correctamente.');
    }
}
