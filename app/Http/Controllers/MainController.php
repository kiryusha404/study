<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Film;
use Illuminate\Http\Request;

class MainController extends Controller
{
    //Оценка фильма
    private function assessment($id){
        $assessment = Feedback::where('id_film', $id)->avg('assessment');
        return $assessment;
    }

    //Главная
    public function index()
    {
        $films = Film::limit(3)->orderBy('id', 'DESC')->get();
        foreach ($films as $film) {
            $film->assessment = $this->assessment($film->id);
        }
        return view('main', compact('films'));
    }

    //Все фильмы
    public function all_films(){
        $films = Film::orderBy('id', 'DESC')->paginate(2);
        foreach ($films as $film) {
            $film->assessment = $this->assessment($film->id);
        }
        return view('films', compact('films'));
    }

    //Карточка фильма
    public function one_film($id){
        $film = Film::FindOrFail($id);
        $comments = Feedback::select('users.name as u_name', 'users.surname as u_surname', 'feedbacks.*')
            ->where('id_film', $id)
            ->join('users', 'users.id', 'feedbacks.id_user')
            ->get();
        $avg_assessment = Feedback::where('id_film', $id)->avg('assessment');
        return view('film', compact('film', 'comments', 'avg_assessment'));
    }
}
