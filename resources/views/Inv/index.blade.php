@extends('admin.dash')
@section('content')

<div class="card">
    <h2>Listado de productos</h2>
    <a href="{{ route('inventarios.create') }}" class="btn">Nuevo producto</a>
    @if(session('success'))
        <div class="success">{{ session('success')}}</div>
    @endif
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventarios as $inventario)
            <tr>
            <td>{{ $inventario->id }}</td>
            <td>{{ $inventario->nombre }}</td>
            <td>Q {{ number_format($inventario->precio, 2) }}</td>
            <td>{{ $inventario->stock }}</td>
            <td>
                <div class="actions">
                    <a href="{{ route('inventarios.show', $inventario) }}" 
                        class="btn btn-secondary">Ver</a>

                    <a href="{{ route('inventarios.edit', $inventario) }}"
                        class="btn">Editar</a>
                        
                    <form action="{{ route('inventarios.destroy', $inventario) }}" method="POST" onsubmit="return confirm('¿Desea eliminarlo?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Eliminar</button>  
                    </form> 
                </div>
            </td>
        </tr>
@empty
    <tr>
        <td colspan="5">No hay productos</td>
    </tr>
@endforelse
        </tbody>
    </table>
    <div class="pagination">{{$inventarios->links()}}</div>
</div>
@endsection