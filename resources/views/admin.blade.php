@extends('layouts.app')

@section('content')
    <div class="container">

        <h1 class="h1_main">Фильмы</h1>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Добавить фильм
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Добавить фильм</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{route('add_film')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Фото</label>
                                <input class="form-control" type="file" id="formFile" name="img" accept="image/*">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label">Название</label>
                                <input type="text" class="form-control" id="exampleFormControlInput1" name="name">
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">Описание</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="description"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                {{ __('Создать') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 g-4">

            @foreach($films as $film)


                <div class="col">
                    <div class="card">
                        <a href="{{route('film', $film->id)}}">
                            <img src="{{ asset('img/film/' . $film->img) }}" class="card-img-top" alt="...">
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">{{$film->name}}</h5>
                            <form method="POST" action="{{ route('del_film') }}">
                                @csrf
                                @method('DELETE')
                                <input value="{{ $film->id }}" name="id" type="hidden">
                                <button type="submit" class="btn btn-danger">Удалить</button>
                            </form>
                            <a href="{{route('update_admin', $film->id)}}"><button type="button" class="btn btn-success">Редактировать</button></a>
                        </div>
                    </div>
                </div>


            @endforeach

        </div>
    </div>
@endsection
