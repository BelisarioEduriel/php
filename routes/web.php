<?php
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\PokemonController;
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

Route::get('/clases', function (){
    return view('clases');
})->name('clases');



Route::get('/character', [CharacterController::class, 'index'])->name('characters.index');
Route::get('/pokemon', [PokemonController::class, 'index'])->name('pokemon.index');
