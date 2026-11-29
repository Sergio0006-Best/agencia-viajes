@props(['ciudad', 'imagen', 'precio', 'dias', 'descripcion', 'url'])

<article class="card">
    <img src="{{ asset('img/' . $imagen) }}" alt="Vista de {{ $ciudad }}">
    <div class="card-body">
        <h2>{{ $ciudad }}</h2>
        <p>{{ $descripcion }}</p>
        <ul>
            <li><strong>Precio:</strong> {{ $precio }} €</li>
            <li><strong>Duración:</strong> {{ $dias }} días</li>
        </ul>
        <a class="btn" href="{{ $url }}" target="_blank" rel="noopener">Más información</a>
    </div>
</article>