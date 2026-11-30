@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <article style="max-width: 460px; margin: 1.5rem auto;">
        <hgroup>
            <h1>Iniciar sesión</h1>
            <p>Ingresa con tu cuenta institucional de la posta</p>
        </hgroup>

        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <label>Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}"
                       autocomplete="username" autofocus
                       @error('email') aria-invalid="true" @enderror>
                @error('email') <small>{{ $message }}</small> @enderror
            </label>

            <label>Contraseña
                <input type="password" name="password"
                       autocomplete="current-password"
                       @error('password') aria-invalid="true" @enderror>
                @error('password') <small>{{ $message }}</small> @enderror
            </label>

            <label>
                <input type="checkbox" name="recordar" value="1">
                Mantener la sesión iniciada
            </label>

            <button type="submit" style="width: 100%;">Ingresar</button>
        </form>
    </article>
@endsection