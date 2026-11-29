@extends('layouts.app')
@section('content')
    <h2>Mi perfil de voluntario</h2>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <form class="portal-form" action="{{ route('voluntario.perfil.actualizar') }}" method="POST">
        @csrf
        @method('PUT')
        <label for="habilidades">Mis habilidades:</label>
        <textarea name="habilidades" id="habilidades" required maxlength="1000">{{ old('habilidades', auth()->user()->habilidades) }}</textarea>
        @error('habilidades')
            <p>{{ $message }}</p>
        @enderror
        <label for="intereses">Mis intereses:</label>
        <textarea name="intereses" id="intereses" required maxlength="1000">{{ old('intereses', auth()->user()->intereses) }}</textarea>
        @error('intereses')
            <p>{{ $message }}</p>
        @enderror
        <button class="portal-button" type="submit">
            Guardar perfil
        </button>
    </form>
    <a href="{{ route('voluntario.inicio') }}">Volver al panel</a>
@endsection