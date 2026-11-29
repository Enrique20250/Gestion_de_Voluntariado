@extends('layouts.app')
@section('content')
    <h2>Panel del Voluntario</h2>
    <p>
    <a href="{{ route('voluntario.perfil') }}">Mi perfil</a>
    </p>
    <h3>Actividades disponibles</h3>
    @if ($actividades->isEmpty())
        <p>No hay actividades disponibles por el momento.</p>
    @else
        <table class="portal-table">
            <thead>
                <tr>
                    <th>Actividad</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($actividades as $actividad)
                    <tr>
                        <td>{{ $actividad->nombre }}</td>
                        <td>{{ $actividad->descripcion }}</td>
                        <td>{{ $actividad->fecha }}</td>
                        <td>{{ $actividad->ubicacion }}</td>
                        <td>{{ $actividad->estado }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <h3>Inscribirse en una actividad</h3>

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif

@if (session('error'))
    <p>{{ session('error') }}</p>
@endif
<form class="portal-form" action="{{ route('voluntario.inscribirse') }}" method="POST">
    @csrf
    <label for="actividad_id">Actividad:</label>
    <select name="actividad_id" id="actividad_id" required>
        <option value="">Selecciona una actividad</option>
        @foreach ($actividades as $actividad)
            <option value="{{ $actividad->id }}"
                {{ old('actividad_id') == $actividad->id ? 'selected' : '' }}>
                {{ $actividad->nombre }}
            </option>
        @endforeach
    </select>
    @error('actividad_id')
        <p>{{ $message }}</p>
    @enderror
    <label for="motivo">Motivo de inscripción:</label>
    <textarea name="motivo" id="motivo" required>{{ old('motivo') }}</textarea>
    @error('motivo')
        <p>{{ $message }}</p>
    @enderror
    <button class="portal-button" type="submit">
        Enviar inscripción
    </button>
</form>
<h3>Mis inscripciones</h3>
@if ($inscripciones->isEmpty())
    <p>Aún no tienes inscripciones registradas.</p>
@else
    <table class="portal-table">
        <thead>
            <tr>
                <th>Actividad</th>
                <th>Fecha</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th>Certificado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($inscripciones as $inscripcion)
                <tr>
                    <td>{{ $inscripcion->actividad->nombre }}</td>
                    <td>{{ $inscripcion->actividad->fecha }}</td>
                    <td>{{ $inscripcion->motivo }}</td>
                    <td>{{ $inscripcion->estado }}</td>
                    <td>
    @if (
        $inscripcion->estado == 'Aprobada' &&
        $inscripcion->asistencia == 1 &&
        $inscripcion->actividad->fecha < now()->toDateString()
    )
        <a href="{{ route('voluntario.certificado', $inscripcion->id) }}">
            Ver certificado
        </a>
    @else
        No disponible
    @endif
</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection