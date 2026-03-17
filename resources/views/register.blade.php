@extends('layouts.app')

@section('content')
<div class="auth-page">
    <div class="auth-card">
        <h1>Registro de comprador</h1>
        <p class="subtitle">Crea tu cuenta para explorar productos tecnológicos</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/register">
            @csrf

            <div class="form-group">
                <label>Nombre completo</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Ej. Dulce">
            </div>

            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Ej. dulce@gmail.com">
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Crea una contraseña segura">
            </div>

            <div class="form-group">
                <label>Confirmar contraseña</label>
                <input type="password" name="password_confirmation" placeholder="Repite tu contraseña">
            </div>

            <button type="submit" class="btn-primary">Registrarme</button>
        </form>

        <div class="password-rules">
            La contraseña debe iniciar con mayúscula, incluir al menos una minúscula,
            un número, un carácter especial y tener mínimo 8 caracteres.
        </div>

        <p class="helper-text">
            ¿Ya tienes cuenta? <a href="/">Inicia sesión</a>
        </p>
    </div>
</div>
@endsection