@extends('layouts.app')

@section('content')
    <div class="container">

        <h1 class="h1_main">{{$film->name}}</h1>



        <div class="col">
            <div class="card">
                <img src="{{ asset('img/film/' . $film->img) }}" class="card-img-top" alt="...">
                <div class="card-body">
                    <form method="POST" action="{{ route('edit_admin') }}" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" value="{{$film->id}}" name="id">

                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Фото</label>
                            <input class="form-control" type="file" id="formFile" name="img" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Название</label>
                            <input type="text" class="form-control" id="exampleFormControlInput1" name="name" value="{{$film->name}}">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label">Описание</label>
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="description" >{{ $film->description }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            {{ __('Редактировать') }}
                        </button>
                    </form>


                </div>
            </div>

        </div>




    </div>
@endsection

