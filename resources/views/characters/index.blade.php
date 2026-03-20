<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Rick and Morty Characters</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <div class="flex items-center justify-start p-4">
        <a href="{{ route('hola') }}"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Regresar al inicio
        </a>
    </div>

</head>

<body class="bg-gray-100 p-8">
    <h1 class="text-4xl font-bold text-center mb-10 text-blue-600">Personajes de Rick and Morty</h1>
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <form action="{{ route('characters.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">

            <div class="flex-1">
                <input type="text" name="name" value="{{ request('name') }}"
                    placeholder="Buscar personaje (ej: Rick)"
                    class="w-full border p-2 rounded-md focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="w-full md:w-48">
                <select name="status" class="w-full border p-2 rounded-md">
                    <option value="">Cualquier estado</option>
                    <option value="alive" {{ request('status') == 'alive' ? 'selected' : '' }}>Vivo</option>
                    <option value="dead" {{ request('status') == 'dead' ? 'selected' : '' }}>Muerto</option>
                    <option value="unknown" {{ request('status') == 'unknown' ? 'selected' : '' }}>Desconocido</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                Filtrar
            </button>

            <a href="{{ route('characters.index') }}"
                class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">Limpiar</a>
        </form>
    </div>

    @if (empty($characters))
        <p class="text-center text-red-500 font-bold">No se encontraron personajes con esos filtros.</p>
    @endif
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($characters as $character)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:scale-105 transition-transform">
                <img src="{{ $character['image'] }}" alt="{{ $character['name'] }}" class="w-full">
                <div class="p-4">
                    <h2 class="text-xl font-bold">{{ $character['name'] }}</h2>
                    <p class="text-gray-600">Especie: {{ $character['species'] }}</p>
                    <span
                        class="px-2 py-1 rounded text-xs {{ $character['status'] === 'Alive' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                        {{ $character['status'] }}
                    </span>
                </div>
            </div>
        @endforeach
    </div>
</body>

</html>
