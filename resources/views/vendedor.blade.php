@extends('layouts.app')

@section('content')
<div class="dashboard">
    <aside class="sidebar">
        <h2>Vendedor</h2>
        <p class="user-info">
            {{ session('user_name') }} <br>
            Rol: {{ session('user_role') }}
        </p>

        <ul>
            <li><span>Generar venta</span></li>
            <li><span>Consultar productos</span></li>
            <li><a href="/logout">Cerrar sesión</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h1>Panel de vendedor</h1>
        <p class="page-text">
            Desde aquí puedes visualizar la información de ventas del día.
        </p>

        <div class="cards-grid">
            <div class="info-card">
                <h3>Ventas del día</h3>
                <p class="big-number">$6,000</p>
            </div>

            <div class="info-card">
                <h3>Ventas realizadas</h3>
                <p class="big-number">12</p>
            </div>

            <div class="info-card">
                <h3>Productos disponibles</h3>
                <p class="big-number">18</p>
            </div>
        </div>
    </main>
</div>
@endsection