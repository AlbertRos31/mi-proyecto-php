<h1>Editar producto de Albert</h1>

<form action="{{ route('product.update', $product) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Nombre:</label>
    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required>

    <label for="description">Descripción:</label>
    <textarea id="description" name="description" required>{{ old('description', $product->description) }}</textarea>

    <label for="price">Precio:</label>
    <input id="price" type="number" name="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>

    <label for="stock">Stock:</label>
    <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required>

    <button type="submit">Actualizar</button>
    <a href="{{ route('product.index') }}">Cancelar</a>
</form>