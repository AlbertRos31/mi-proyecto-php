<h1>Crear producto para Albert</h1>

<form action="{{ route('product.store') }}" method="POST">
    @csrf

    <label for="name">Nombre:</label>
    <input id="name" type="text" name="name" value="{{ old('name') }}" required>

    <label for="description">Descripción:</label>
    <textarea id="description" name="description" required>{{ old('description') }}</textarea>

    <label for="price">Precio:</label>
    <input id="price" type="number" name="price" step="0.01" min="0" value="{{ old('price') }}" required>

    <label for="stock">Stock:</label>
    <input id="stock" type="number" name="stock" min="0" value="{{ old('stock') }}" required>

    <button type="submit">Guardar</button>
    <a href="{{ route('product.index') }}">Cancelar</a>
</form>