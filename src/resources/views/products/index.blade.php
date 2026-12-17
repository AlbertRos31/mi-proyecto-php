<h1>Productos de Albert</h1>

<p><a href="{{ route('product.create') }}">Crear producto</a></p>

@forelse ($products as $product)
    <article>
        <h2>{{ $product->name }}</h2>
        <p>{{ $product->description }}</p>
        <p>Precio: {{ number_format($product->price, 2) }}</p>
        <p>Stock: {{ $product->stock }}</p>

        <a href="{{ route('product.show', $product) }}">Ver</a>
        <a href="{{ route('product.edit', $product) }}">Editar</a>

        <form action="{{ route('product.destroy', $product) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    </article>
@empty
    <p>No hay productos todavía.</p>
@endforelse