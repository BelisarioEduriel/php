<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class PokemonController extends Controller
{
    public function index(Request $request)
    {
        // 1. Capturar la búsqueda del usuario
        $search = strtolower($request->input('name'));

        // 2. Hacer el fetch de una lista generosa (ej. 150 para la primera generación)
        $response = Http::get('https://pokeapi.co/api/v2/pokemon?limit=150');

        // Convertimos a Colección de Laravel para poder filtrar fácil
        $allPokemons = collect($response->json()['results'] ?? []);

        // 3. Aplicar filtro de búsqueda si existe
        if ($search) {
            $allPokemons = $allPokemons->filter(function ($pokemon) use ($search) {
                return str_contains($pokemon['name'], $search);
            });
        }

        // 4. Extraer los datos necesarios (Nombre e Imagen)
        $pokemons = $allPokemons->map(function ($pokemon) {
            // Extraemos el ID de la URL (ej: https://pokeapi.co/api/v2/pokemon/25/)
            $id = basename($pokemon['url']);

            return [
                'id'    => $id,
                'name'  => ucfirst($pokemon['name']),
                // Usamos la imagen oficial de alta calidad
                'image' => "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/{$id}.png"
            ];
        });

        return view('pokemon.index', compact('pokemons'));
    }
}
