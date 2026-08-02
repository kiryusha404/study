<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create_feedback(Request $request)
    {

        $validated = $request->validate([
            'id_film' => 'required',
            'assessment' => 'required',
            'description' => 'required',
        ]);

        $feedback = new Feedback();
        $feedback->id_film = $validated['id_film'];
        $feedback->assessment = $validated['assessment'];
        $feedback->description = $validated['description'];
        $feedback->id_user = Auth::id();

        $feedback->save();

        return redirect()->back();
    }

    private function is_admin()
    {
        if(Auth::user()->is_admin){
            return false;
        }
        return true;
    }

    public function admin_index(){
        if($this->is_admin()){
            return redirect('/');
        }

        $films = Film::all();

        return view('admin', compact('films'));
    }

    public function admin_add(Request $request){
        if($this->is_admin()){
            return redirect('/');
        }

        $validated = $request->validate([
            'img' => 'required',
            'name' => 'required',
            'description' => 'required',
        ]);

        $film = new Film();

        $film->img = $validated['img'];
        $film->description = $validated['description'];
        $film->name = $validated['name'];
        $film->save();

        return redirect()->back();
    }


    public function admin_del(Request $request){
        if($this->is_admin()){
            return redirect('/');
        }

        $film = Film::FindOrFail($request->id);

        $film->delete();

        return redirect()->back();
    }

    public function admin_update($id){
        if($this->is_admin()){
            return redirect('/');
        }

        $film = Film::FindOrFail($id);

        return view('update', compact('film'));
    }

    public function admin_edit(Request $request){
        if($this->is_admin()){
            return redirect('/');
        }

        $validated = $request->validate([
            'id' => 'required',
            'img' => 'required',
            'name' => 'required',
            'description' => 'required',
        ]);

        $film = Film::FindOrFail($validated['id']);

        $film->img = $validated['img'];
        $film->description = $validated['description'];
        $film->name = $validated['name'];
        $film->save();

        return redirect()->route('admin');
    }
}
