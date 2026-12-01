@extends('landing.layouts.landing')

@section('title', 'Services')

@section('content')
    <h1>Servicios</h1>

    <div class="cards">
        <x-card image="paris.png" title="París" price="799" days="5">
            La ciudad del amor, con la Torre Eiffel y el Louvre.
        </x-card>

        <x-card image="roma.png" title="Roma" price="699" days="4">
            Historia viva: el Coliseo, el Vaticano y la Fontana de Trevi.
        </x-card>

        <x-card image="lisboa.png" title="Lisboa" price="549" days="4">
            Tranvías, miradores y buena gastronomía junto al Tajo.
        </x-card>
    </div>
@endsection