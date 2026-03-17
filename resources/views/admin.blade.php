@extends('layouts.app')

@section('content')
<div class="dashboard">
    <aside class="sidebar">
        <h2>Admin</h2>
        <p class="user-info">
            {{ session('user_name') }} <br>
            Rol: {{ session('user_role') }}
        </p>

        <ul>
            <li><span>Registrar nuevos productos</span></li>
            <li><span>Proveedores</span></li>
            <li><a href="/logout">Cerrar sesión</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h1>Panel de administración</h1>
        <p class="page-text">
            Bienvenido al panel principal del administrador del sistema TechZone.
        </p>

        <div class="cards-grid">
            <div class="info-card">
                <h3>Ventas totales</h3>
                <p class="big-number">$50,000</p>
            </div>

            <div class="info-card">
                <h3>Usuarios registrados</h3>
                <p class="big-number">25</p>
            </div>

            <div class="info-card">
                <h3>Productos activos</h3>
                <p class="big-number">18</p>
            </div>
        </div>
    </main>
</div>
@endsection