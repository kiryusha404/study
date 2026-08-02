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
                    @if(auth()->check())
                    <form method="POST" action="{{ route('add_feedback') }}">
                        @csrf
                        <div class="mb-3">
                            <input value="{{$film->id}}" type="hidden" name="id_film">
                            <label for="exampleFormControlInput1" class="form-label">Оценка</label>
                            <select name="assessment" id="assessment">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                                <option value="9">9</option>
                                <option value="10">10</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label">Отзыв</label>
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="description"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            {{ __('Отправить') }}
                        </button>
                    </form>
                    @endif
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
