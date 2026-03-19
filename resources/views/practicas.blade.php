<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prácticas de Rutas en Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 min-h-screen flex items-center justify-center p-6 text-slate-200">

    <div class="max-w-2xl w-full bg-slate-800 rounded-3xl shadow-2xl overflow-hidden border border-slate-700">

        <div class="bg-slate-700 px-6 py-3 flex items-center gap-2">
            <div class="w-3 h-3 rounded-full bg-red-500"></div>
            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
            <div class="w-3 h-3 rounded-full bg-green-500"></div>
            <span class="ml-4 text-xs font-mono text-slate-400">routes/web.php</span>
        </div>

        <div class="p-8">
            <h1 class="text-3xl font-bold text-white mb-2">
                Prácticas de <span class="text-orange-500 italic">Rutas</span>
            </h1>
            <p class="text-slate-400 mb-8">
                Experimentando con el sistema de enrutamiento de Laravel.
            </p>

            <div class="space-y-4 font-mono text-sm">
                <div class="p-4 bg-slate-900 rounded-xl border border-slate-700 flex justify-between items-center group hover:border-orange-500 transition-colors">
                    <span class="text-blue-400">Route::<span class="text-green-400">get</span>('/home')</span>
                    <span class="text-slate-500 text-xs px-2 py-1 bg-slate-800 rounded">Vista Simple</span>
                </div>

                <div class="p-4 bg-slate-900 rounded-xl border border-slate-700 flex justify-between items-center group hover:border-orange-500 transition-colors">
                    <span class="text-blue-400">Route::<span class="text-green-400">post</span>('/user/{id}')</span>
                    <span class="text-slate-500 text-xs px-2 py-1 bg-slate-800 rounded">Parámetros</span>
                </div>

                <div class="p-4 bg-slate-900 rounded-xl border border-slate-700 flex justify-between items-center group hover:border-orange-500 transition-colors">
                    <span class="text-blue-400">Route::<span class="text-green-400">name</span>('dashboard')</span>
                    <span class="text-slate-500 text-xs px-2 py-1 bg-slate-800 rounded">Rutas con Nombre</span>
                </div>
            </div>

            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                <a href="{{ route('funciones') }}" class="text-center px-6 py-3 bg-orange-600 hover:bg-orange-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-orange-900/20">
                    Funciones
                </a>
                <a href="https://laravel.com/docs/12.x/routing" target="_blank" class="text-center px-6 py-3 bg-slate-700 hover:bg-slate-600 text-white font-bold rounded-xl transition-all">
                    Ver Documentación
                </a>
            </div>
        </div>

    </div>

</body>

</html>