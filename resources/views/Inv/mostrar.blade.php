@extends('admin.dash')
@section('content')
<div class="card">
    <h2>Detalle del producto</h2>
        <p><strong>Id:</strong> {{ $inventario->id }}</p>
        <p><strong>Nombre:</strong> {{ $inventario->nombre }}</p>
        <p><strong>Descripción:</strong> {{ $inventario->descripcion ?? 'Sin descripción' }}</p>
        <p><strong>Precio:</strong> Q {{ number_format($inventario->precio, 2) }}</p>
        <p><strong>Stock:</strong> {{ $inventario->stock }}</p>
    @auth
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('inventarios.edit', $inventario) }}" class="btn">Editar</a>
        @endif
    @endauth
    <a href="{{ route('inventarios.index') }}" class="btn btn-secondary">Regresar</a>
</div>
@endsection