@extends('layouts.app')

@section('content')
<div class="auth-page">
    <div class="auth-card">
        <h1>Iniciar sesión</h1>
        <p class="subtitle">Sistema de venta de accesorios y componentes de computadora</p>

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Ej. usuario@correo.com">
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Ingresa tu contraseña">
            </div>

            <button type="submit" class="btn-primary">Entrar</button>
        </form>

        <p class="helper-text">
            ¿No tienes cuenta? <a href="/register">Regístrate como comprador</a>
        </p>
    </div>
</div>
@endsection