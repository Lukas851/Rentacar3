<?php

use Illuminate\Support\Facades\Route;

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
