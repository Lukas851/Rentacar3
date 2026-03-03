<?php

use Illuminate\Support\Facades\Route;

<<<<<<< HEAD
Route::get('/', function () {
    return view('welcome');
});
=======
Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/UvjetiKoristenja', function () {
    return view('UvjetiKoristenja');
});
Route::get('/PolitikaPrivatnosti', function () {
    return view('PolitikaPrivatnosti');
});
Route::get('/Projekt_upit', function () {
    return view('Projekt_upit');
});
>>>>>>> 42c3357d9e604aca065993a0f70ccadba43d6388
