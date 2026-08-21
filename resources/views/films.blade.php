@extends('layouts.app')

@section('content')
    <div class="container">

        <h1 class="h1_main">Фильмы</h1>

        <div class="row row-cols-1 row-cols-md-2 g-4">

            @foreach($films as $film)


                <div class="col">
                    <div class="card">
                        <a href="{{route('film', $film->id)}}">
                            <img src="{{ asset('img/film/' . $film->img) }}" class="card-img-top" alt="...">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">{{$film->name}}</h5>
                            <p class="card-text">Оценка: {{ $film->assessment }}</p>
                        </div>
                    </div>
                </div>


            @endforeach
                <div>
                    {{$films->links()}}
                </div>
        </div>
    </div>
@endsection
