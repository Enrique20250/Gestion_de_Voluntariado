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
        </tr>
    </thead>
    <tbody>
        @foreach ($postulaciones as $postulacion)
            <tr>
                <td>{{ $postulacion['voluntario'] }}</td>
                <td>{{ $postulacion['actividad'] }}</td>
                <td>{{ $postulacion['fecha'] }}</td>
                <td>{{ $postulacion['estado'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
<h3>Registrar una actividad</h3>
<form class="portal-form" action="#" method="POST">
    @csrf
    <label for="nombre">Nombre de la actividad:</label>
    <input type="text" name="nombre" id="nombre" required>
    @error('nombre')
        <p>{{ $message }}</p>
    @enderror
    <label for="fecha">Fecha:</label>
    <input type="date" name="fecha" id="fecha" required>
    @error('fecha')
        <p>{{ $message }}</p>
    @enderror
    <label for="ubicacion">Ubicación:</label>
    <input type="text" name="ubicacion" id="ubicacion" required>
    @error('ubicacion')
        <p>{{ $message }}</p>
    @enderror
    <label for="perfil">Perfil del voluntario:</label>
    <textarea name="perfil" id="perfil" required></textarea>
    @error('perfil')
        <p>{{ $message }}</p>
    @enderror
    <button class="portal-button" type="submit">Registrar actividad</button>
</form>
@endsection