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

Route::post('/feedback/create', [App\Http\Controllers\HomeController::class, 'create_feedback'])->name('add_feedback');

Auth::routes();


Route::get('/admin', [App\Http\Controllers\HomeController::class, 'admin_index'])->name('admin');
Route::post('/admin/film/add', [App\Http\Controllers\HomeController::class, 'admin_add'])->name('add_film');
Route::delete('/admin/film/del', [App\Http\Controllers\HomeController::class, 'admin_del'])->name('del_film');


Route::get('/admin/edit/{id}', [App\Http\Controllers\HomeController::class, 'admin_update'])->name('update_admin');
Route::post('/admin/edit', [App\Http\Controllers\HomeController::class, 'admin_edit'])->name('edit_admin');
