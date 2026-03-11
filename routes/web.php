<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});
/*
Route::get('/', function () {
    $posts = Post::with('user')->latest()->get();
    return view('welcome', compact('posts'));
});
*/

Route::get('/UvjetiKoristenja', function () {
    return view('UvjetiKoristenja');
});
Route::get('/PolitikaPrivatnosti', function () {
    return view('PolitikaPrivatnosti');
});
Route::get('/Projekt_upit', function () {
    return view('Projekt_upit');
});
Route::get('/Registracija', function () {
    return view('Registracija');
});
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

