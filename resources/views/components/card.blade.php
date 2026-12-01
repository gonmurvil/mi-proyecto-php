@props(['image', 'title', 'price', 'days', 'link'])

<div class="card">
    <img src="{{ asset('assets/images/' . $image) }}" alt="Imagen de {{ $title }}">
    <h2>{{ $title }}</h2>
    <p>Precio: {{ $price }} €</p>
    <p>Duración: {{ $days }} días</p>
    <p>{{ $slot }}</p>
</div>