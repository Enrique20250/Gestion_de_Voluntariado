<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\Inscripcion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VoluntarioController extends Controller
{
    public function inicio(): View
    {
        $actividades = Actividad::where('estado', 'Disponible')
            ->orderBy('fecha')
            ->get();
        $inscripciones = Inscripcion::with('actividad')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('voluntario.inicio', compact('actividades', 'inscripciones'));
    }

    public function perfil(): View
    {
        return view('voluntario.perfil');
    }

    public function actualizarPerfil(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'habilidades' => ['required', 'string', 'max:1000'],
            'intereses' => ['required', 'string', 'max:1000'],
        ]);

        auth()->user()->update($datos);

        return back()->with('success', 'Tu perfil se actualizó correctamente.');
    }

    public function inscribirse(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'actividad_id' => ['required', 'exists:actividades,id'],
            'motivo' => ['required', 'string', 'min:10', 'max:500'],
        ]);
        $existe = Inscripcion::where('user_id', auth()->id())
            ->where('actividad_id', $datos['actividad_id'])
            ->exists();

        if ($existe) {
            return back()->with('error', 'Ya estás inscrito en esta actividad.');
        }
        Inscripcion::create([
            'user_id' => auth()->id(),
            'actividad_id' => $datos['actividad_id'],
            'motivo' => $datos['motivo'],
        ]);

        return back()->with('success', 'Tu inscripción se registró correctamente.');
    }

    public function certificado(Inscripcion $inscripcion): View
    {
        $esPropietario = (int) $inscripcion->user_id === (int) auth()->id();
        $estaAprobada = (string) $inscripcion->estado === 'Aprobada';
        $tieneAsistencia = (bool) $inscripcion->asistencia;
        $actividadFinalizada = $inscripcion->actividad->fecha < now()->toDateString();
        if (! $esPropietario || ! $estaAprobada || ! $tieneAsistencia || ! $actividadFinalizada) {
            abort(403);
        }

        return view('voluntario.certificado', compact('inscripcion'));
    }
}
