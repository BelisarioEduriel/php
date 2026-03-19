<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Laravel PokéDex</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-red-50 p-6 md:p-12">

    <div class="max-w-6xl mx-auto">
        <header class="text-center mb-10">
            <h1 class="text-5xl font-black text-red-600 mb-2">PokéDex</h1>
            <p class="text-gray-600 font-medium">Busca y filtra tus Pokémon favoritos</p>
        </header>

        <div class="bg-white p-4 rounded-2xl shadow-xl mb-10 border-4 border-red-500">
            <form action="{{ route('pokemon.index') }}" method="GET" class="flex gap-4">
                <input type="text" name="name" value="{{ request('name') }}"
                    placeholder="Nombre del Pokémon... (ej: Bulbasaur)"
                    class="flex-1 p-3 rounded-xl border-2 border-gray-100 focus:border-red-400 outline-none font-bold text-gray-700">

                <button type="submit"
                    class="bg-red-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-red-700 transition shadow-lg uppercase tracking-wider">
                    Buscar
                </button>

                @if (request('name'))
                    <a href="{{ route('pokemon.index') }}"
                        class="bg-red-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-red-700 transition shadow-lg uppercase tracking-wider">
                        Limpiar
                    </a>
                @endif
            </form>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @forelse ($pokemons as $pokemon)
                <div
                    class="bg-gradient-to-br from-red-100 via-white to-red-50 rounded-2xl p-6 shadow-lg hover:shadow-2xl transition-all border-2 border-red-200 group relative overflow-hidden flex flex-col items-center">
                    <span
                        class="absolute top-2 right-4 text-red-300 font-black text-3xl group-hover:text-red-500 italic transition">
                        #{{ str_pad($pokemon['id'], 3, '0', STR_PAD_LEFT) }}
                    </span>

                    <div
                        class="w-28 h-28 rounded-full bg-white shadow-inner flex items-center justify-center mb-4 group-hover:scale-105 transition">
                        <img src="{{ $pokemon['image'] }}" alt="{{ $pokemon['name'] }}"
                            class="w-24 h-24 object-contain" />
                    </div>

                    <div class="text-center mt-2">
                        <h2 class="text-lg font-extrabold text-red-600 uppercase tracking-tight">{{ $pokemon['name'] }}
                        </h2>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <p class="text-2xl font-bold text-gray-400 italic">No se encontraron Pokémon con ese nombre.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>

</html>
