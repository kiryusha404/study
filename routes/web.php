<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


//главаная страница
Route::get('/', [App\Http\Controllers\MainController::class, 'index'])->name('main');
Route::get('/films', [App\Http\Controllers\MainController::class, 'all_films'])->name('films');
Route::get('/film/{id}', [App\Http\Controllers\MainController::class, 'one_film'])->name('film');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
