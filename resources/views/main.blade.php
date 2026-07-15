@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="h1_main">Киноман</h1>
        <div id="carouselExampleCaptions" class="carousel slide">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0"  class="active"  aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">

                @foreach($films as $film)

                <div class="carousel-item  @if($loop->first) active @endif">
                    <a href="{{route('film', $film->id)}}">
                    <img src="{{ asset('img/film/' . $film->img) }}" class="d-block w-100" alt="...">
                    </a>
                    <div class="carousel-caption d-none d-md-block">
                        <h5>{{ $film->name }}</h5>
                        <p>Оценка: {{ $film->assessment }}</p>
                    </div>
                </div>

                @endforeach

            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <h2>Почему мы?</h2>
        <p>dvfdvfdfd v fdv fd v fd vfdv df v fd v df vfd v df fdkvmdfokjm oifdhoodfuh ouh oudfh</p>
    </div>

@endsection
