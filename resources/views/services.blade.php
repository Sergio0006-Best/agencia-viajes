@extends('layouts.app')

@section('title', 'Services')

@section('content')
    <h1>Nuestros destinos</h1>

    <section class="grid">
        <x-card ciudad="París" imagen="paris.jpg" :precio="650" :dias="5"
                descripcion="La ciudad del amor, con la Torre Eiffel y el Louvre."
                url="https://es.wikipedia.org/wiki/Par%C3%ADs" />

        <x-card ciudad="Roma" imagen="Roma.jpg" :precio="580" :dias="4"
                descripcion="Historia viva: Coliseo, Vaticano y la Fontana de Trevi."
                url="https://es.wikipedia.org/wiki/Roma" />

        <x-card ciudad="Tokio" imagen="tokio.jpg" :precio="1450" :dias="9"
                descripcion="Tradición y tecnología en la metrópoli más grande del mundo."
                url="https://es.wikipedia.org/wiki/Tokio" />
    </section>
@endsection