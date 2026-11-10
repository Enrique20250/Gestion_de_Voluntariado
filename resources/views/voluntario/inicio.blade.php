@extends('layouts.app')
@section('content')
<h2>Panel del Voluntario</h2>
<h3>Actividades disponibles</h3>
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
        @foreach ($actividades as $actividad)
            <tr>
                <td>{{ $actividad['nombre'] }}</td>
                <td>{{ $actividad['fecha'] }}</td>
                <td>{{ $actividad['ubicacion'] }}</td>
                <td>{{ $actividad['estado'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<h3>Postular a una actividad</h3>
<form class="portal-form" action="#" method="POST">
    @csrf
    <label for="actividad">Actividad:</label>
    <select name="actividad" id="actividad" required>
        <option value="">Selecciona una actividad</option>
        @foreach ($actividades as $actividad)
            <option value="{{ $actividad['nombre'] }}">
                {{ $actividad['nombre'] }}
            </option>
        @endforeach
    </select>
    @error('actividad')
        <p>{{ $message }}</p>
    @enderror
    <label for="motivo">Motivo de postulación:</label>
    <textarea name="motivo" id="motivo" required></textarea>
    @error('motivo')
        <p>{{ $message }}</p>
    @enderror
    <button class="portal-button" type="submit">Enviar postulación</button>
</form>
@endsection