@extends('layouts.app')

@section('content')
    <div class="container">

        <h1 class="h1_main">{{$film->name}}</h1>



            <div class="col">
                <div class="card">
                    <img src="{{ asset('img/film/' . $film->img) }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4 class="card-title"> Оценка: {{$avg_assessment}}</h4>
                        <p class="card-text">{{ $film->description }}</p>
                    </div>
                    @foreach($comments as $comment)
                        <hr/>
                        <h5>{{ $comment->u_name }} {{ $comment->u_surname }}</h5>
                        <p>Оценка: {{$comment->assessment}}</p>
                        <p>{{$comment->description}}</p>
                    @endforeach
                </div>

            </div>




    </div>
@endsection
