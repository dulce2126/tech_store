@extends('layouts.app')

@section('content')
<div class="dashboard">
    <aside class="sidebar">
        <h2>Comprador</h2>
        <p class="user-info">
            {{ session('user_name') }} <br>
            Rol: {{ session('user_role') }}
        </p>

        <ul>
            <li><span>Catálogo</span></li>
            <li><span>Ofertas</span></li>
            <li><a href="/logout">Cerrar sesión</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h1>Catálogo de productos</h1>
        <p class="page-text">
            Explora accesorios y componentes de computadora disponibles en la tienda.
        </p>

        <div class="cards-grid">
            @forelse($productos as $producto)
                <div class="product-card">
                    <h3>{{ $producto->nombre }}</h3>
                    <p>{{ $producto->descripcion }}</p>
                    <p class="price">$ {{ $producto->precio }}</p>
                    <span class="badge">Stock: {{ $producto->stock }}</span>
                </div>
            @empty
                <div class="info-card">
                    <h3>No hay productos registrados</h3>
                    <p>Agrega productos en la base de datos para mostrarlos aquí.</p>
                </div>
            @endforelse
        </div>
    </main>
</div>
@endsection