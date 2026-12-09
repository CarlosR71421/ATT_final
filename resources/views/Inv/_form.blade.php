<form action="{{ isset($inventario) && $inventario->exists ? route('inventarios.update', $inventario)
            : route('inventarios.store') }}"  method="POST">
    @csrf

    @if(isset($inventario) && $inventario->exists)
        @method('PUT')
    @endif

    <label for="nombre">Nombre del producto</label>
    <input id="nombre" type="text" name="nombre" value="{{ old('nombre', $inventario->nombre ?? '') }}"
            required maxlength="50">
    @error('nombre')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $inventario->descripcion ?? '') }}</textarea>
    @error('descripcion')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="precio">Precio</label>
    <input id="precio"
            type="number"
            name="precio"
            min="0"
            step="0.01"
            value="{{ old('precio', $inventario->precio ?? '') }}"
            required>
    @error('precio')
        <div class="error">{{ $message }}</div>
    @enderror

    <label for="stock">Stock</label>
    <input id="stock"
            type="number"
            name="stock"
            min="0"
            value="{{ old('stock', $inventario->stock ?? '') }}"
            required>
    @error('stock')
        <div class="error">{{ $message }}</div>
    @enderror

    <button type="submit">
        {{ isset($inventario) && $inventario->exists ? 'Actualizar producto' : 'Guardar producto' }}
    </button>

    <a href="{{ route('inventarios.index') }}" class="btn btn-secondary">Cancelar</a>
</form>