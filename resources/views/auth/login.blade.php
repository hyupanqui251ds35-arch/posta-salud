@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <article style="max-width: 440px; margin: 2rem auto; padding: 0; overflow: hidden; border: 1px solid #cbd5e1; box-shadow: 0 10px 25px rgba(12, 74, 110, 0.10);">
        <header style="background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 100%); color: #ffffff; padding: 1.5rem 1.75rem; margin: 0; border-bottom: none; text-align: center;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; border-radius: 50%; background: rgba(255,255,255,0.16); margin-bottom: 0.65rem;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2c0 1.1.9 2 2 2h5v5c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2h-2z"/>
                </svg>
            </div>
            <h1 style="color: #ffffff; font-size: 1.35rem; margin: 0;">Acceso al Sistema</h1>
            <p style="color: #bae6fd; font-size: 0.9rem; margin: 0.25rem 0 0;">Posta de Salud Comunitaria · Personal autorizado</p>
        </header>

        <div style="padding: 1.75rem;">
            <form method="POST" action="{{ route('login.store') }}" novalidate style="margin: 0;">
                @csrf

                <label>Correo electrónico
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="usuario@posta.test"
                           autocomplete="username" autofocus
                           @error('email') aria-invalid="true" @enderror>
                    @error('email') <small>{{ $message }}</small> @enderror
                </label>

                <label>Contraseña
                    <input type="password" name="password"
                           placeholder="••••••••"
                           autocomplete="current-password"
                           @error('password') aria-invalid="true" @enderror>
                    @error('password') <small>{{ $message }}</small> @enderror
                </label>

                <label style="margin-bottom: 1.25rem;">
                    <input type="checkbox" name="recordar" value="1">
                    Mantener la sesión iniciada
                </label>

                <button type="submit" style="width: 100%; font-weight: 600;">Ingresar al sistema</button>
            </form>
        </div>

        <footer style="background: #f8fafc; padding: 0.85rem 1.75rem; margin: 0; border-top: 1px solid #e2e8f0; text-align: center;">
            <small style="color: #64748b;">Conexión segura · Control de acceso por roles</small>
        </footer>
    </article>
@endsection