<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('hola');
});

Route::get('/practicas', function () {
    return view('practicas');
})->name('practicas');

Route::get('funciones', function () {
    return view('funciones');
})->name('funciones');