@extends('layouts.app')
@section('content')
    <h2>Panel del Coordinador</h2>
    <h3>Postulaciones recibidas</h3>
 
<table class="portal-table">
    <thead>
        <tr>
            <th>Voluntario</th>
            <th>Actividad</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Asistencia</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($postulaciones as $postulacion)
            <tr>
                <td>{{ $postulacion->usuario->name }}</td>
                <td>{{ $postulacion->actividad->nombre }}</td>
                <td>{{ $postulacion->actividad->fecha }}</td>
                <td>
                        {{ $postulacion->estado }}
                    @if ($postulacion->estado == 'Pendiente')
                        <form action="{{ route('coordinador.inscripciones.actualizar', $postulacion->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="Aprobada">
                            <button type="submit">Aprobar</button>
                        </form>
                        <form action="{{ route('coordinador.inscripciones.actualizar', $postulacion->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="Rechazada">
                            <button type="submit">Rechazar</button>
                        </form>
                    @endif
                </td>
                <td>
                    @if ($postulacion->estado == 'Aprobada')
                        @if ($postulacion->asistencia === null)
                            <form action="{{ route('coordinador.inscripciones.asistencia', $postulacion->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="asistencia" value="1">
                                <button type="submit">Asistió</button>
                            </form>
                            <form action="{{ route('coordinador.inscripciones.asistencia', $postulacion->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="asistencia" value="0">
                                <button type="submit">No asistió</button>
                            </form>
                        @elseif ($postulacion->asistencia)
                            Asistió
                        @else
                            No asistió
                        @endif
                    @else
                        Pendiente de aprobación
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Todavía no hay inscripciones registradas.</td>
            </tr>
        @endforelse
    </tbody>
</table>
    <h3>Registrar una actividad</h3>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <form class="portal-form" action="{{ route('coordinador.actividades.guardar') }}" method="POST">
        @csrf
        <label for="nombre">Nombre de la actividad:</label>
        <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required>
        @error('nombre')
            <p>{{ $message }}</p>
        @enderror
        <label for="descripcion">Descripción de la actividad:</label>
        <textarea name="descripcion" id="descripcion" required>{{ old('descripcion') }}</textarea>
        @error('descripcion')
            <p>{{ $message }}</p>
        @enderror
        <label for="fecha">Fecha:</label>
        <input type="date" name="fecha" id="fecha" value="{{ old('fecha') }}" required>
        @error('fecha')
            <p>{{ $message }}</p>
        @enderror
        <label for="ubicacion">Ubicación:</label>
        <input type="text" name="ubicacion" id="ubicacion" value="{{ old('ubicacion') }}" required>
        @error('ubicacion')
            <p>{{ $message }}</p>
        @enderror
        <label for="perfil">Perfil del voluntario:</label>
        <textarea name="perfil" id="perfil" required>{{ old('perfil') }}</textarea>
        @error('perfil')
            <p>{{ $message }}</p>
        @enderror
        <button class="portal-button" type="submit">Registrar actividad</button>
    </form>
    <h3>Actividades registradas</h3>
    <table class="portal-table">
        <thead>
            <tr>
                <th>Actividad</th>
                <th>Fecha</th>
                <th>Ubicación</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($actividades as $actividad)
                <tr>
                    <td>{{ $actividad->nombre }}</td>
                    <td>{{ $actividad->fecha }}</td>
                    <td>{{ $actividad->ubicacion }}</td>
                    <td>{{ $actividad->estado }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Todavía no hay actividades registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection