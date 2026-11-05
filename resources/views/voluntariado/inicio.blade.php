@extends('layouts.app')
@section('content')
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-2">
            Panel del Voluntario
        </h1>
        <p class="mb-6">
            Bienvenido al Portal de Gestión de Voluntariado.
        </p>
        <h2 class="text-xl font-semibold mb-4">
            Actividades disponibles
        </h2>
        <table class="w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-3">Actividad</th>
                    <th class="border p-3">Fecha</th>
                    <th class="border p-3">Ubicación</th>
                    <th class="border p-3">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($actividades as $actividad)
                    <tr>
                        <td class="border p-3">{{ $actividad['nombre'] }}</td>
                        <td class="border p-3">{{ $actividad['fecha'] }}</td>
                        <td class="border p-3">{{ $actividad['ubicacion'] }}</td>
                        <td class="border p-3">{{ $actividad['estado'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <h2 class="text-xl font-semibold mt-8 mb-4">
            Postular a una actividad
        </h2>
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <div>
                <label>Seleccionar actividad</label>
                <select name="actividad" required class="w-full border p-2">
                    <option value="">Seleccione una actividad</option>
                    @foreach ($actividades as $actividad)
                        <option value="{{ $actividad['nombre'] }}">
                            {{ $actividad['nombre'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Motivo de postulación</label>
                <textarea name="motivo" required class="w-full border p-2"></textarea>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Enviar postulación
            </button>
        </form>
    </div>
@endsection

