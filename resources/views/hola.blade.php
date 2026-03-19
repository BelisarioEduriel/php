<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prácticas Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">

    <div class="bg-white p-10 rounded-2xl shadow-xl border-t-4 border-red-500 transition-transform hover:scale-105 duration-300">
        <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">
            ¡Hola, <span class="text-red-600">Mundo!</span>
        </h1>
        <p class="mt-4 text-gray-500 text-center text-lg">
            Empezando mis prácticas en <span class="font-semibold">Laravel</span>.
        </p>

        <div class="mt-6 flex justify-center">
            <button class="px-6 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors">
                <a href="{{ route('practicas') }}" class="block"> Ir a Practicas </a>
            </button>
        </div>
        <div class="mt-6 flex justify-center">
            <button class="px-6 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors">
                <a href="{{ route('clases') }}" class="block"> Ir a Clases </a>
            </button>
        </div>
        <div class="mt-6 flex justify-center">
            <button class="px-6 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors">
                <a href="{{ route('funciones') }}" class="block"> Ir a Funciones </a>
            </button>
        </div>
        <div class="mt-6 flex justify-center">
            <button class="px-6 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors">
                <a href="{{ route('characters.index') }}" class="block"> Ir a Rick and Morty </a>
            </button>
        </div>
        <div class="mt-6 flex justify-center">
            <button class="px-6 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors">
                <a href="{{ route('pokemon.index') }}" class="block"> Ir a Poke API </a>
            </button>
        </div>
    </div>

</body>
</html>
