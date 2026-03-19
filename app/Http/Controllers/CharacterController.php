<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Illuminate\Http\Request;


class CharacterController extends Controller
{
public function index(Request $request)
{
    // Capturamos los datos del formulario
    $name = $request->input('name');
    $status = $request->input('status');

    // Construimos la petición con los filtros
    $response = Http::get('https://rickandmortyapi.com/api/character', [
        'name' => $name,
        'status' => $status,
    ]);

    $characters = $response->json()['results'] ?? [];

    return view('characters.index', compact('characters'));
}
}
