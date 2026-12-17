<h1>Detalle del producto de Albert</h1>

<p><strong>Nombre:</strong> {{ $product->name }}</p>
<p><strong>Descripción:</strong> {{ $product->description }}</p>
<p><strong>Precio:</strong> {{ number_format($product->price, 2) }}</p>
<p><strong>Stock:</strong> {{ $product->stock }}</p>

<a href="{{ route('product.edit', $product) }}">Editar</a>
<a href="{{ route('product.index') }}">Volver al listado</a>