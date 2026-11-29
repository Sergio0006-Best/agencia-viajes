@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <h1>Contacto</h1>

    <img class="mapa" src="{{ asset('img/mapa.jpg') }}" alt="Mapa de la ubicación de la agencia">

    <ul class="contacto">
        <li><strong>Teléfono:</strong> <a href="tel:+34600123456">+34 600 123 456</a></li>
        <li><strong>Email:</strong> <a href="mailto:info@viajesaurora.es">info@viajesaurora.es</a></li>
        <li><strong>Dirección:</strong> Calle Mayor 12, 28013 Madrid</li>
    </ul>
@endsection