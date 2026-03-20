<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prácticas Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-slate-200 via-slate-50 to-blue-100 min-h-screen flex items-center justify-center p-6 font-sans">

    <div
        class="max-w-2xl w-full bg-white p-10 rounded-[2.5rem] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.1)] border-2 border-slate-900 relative overflow-hidden">

        <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-100 rounded-full blur-3xl opacity-50"></div>

        <div class="text-center mb-10 relative">
            <h1 class="text-5xl font-black text-slate-900 tracking-tight">
                ¡Hola, <span
                    class="bg-clip-text text-transparent bg-gradient-to-r from-red-600 to-orange-500">Mundo!</span>
            </h1>
            <p class="mt-3 text-slate-500 font-bold uppercase tracking-[0.2em] text-xs">Prácticas de Laravel</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @php
                $links = [
                    ['route' => 'practicas', 'label' => 'Prácticas', 'icon' => '⚡'],
                    ['route' => 'clases', 'label' => 'Clases', 'icon' => '📚'],
                    ['route' => 'funciones', 'label' => 'Funciones', 'icon' => '⚙️'],
                    ['route' => 'characters.index', 'label' => 'Rick and Morty', 'icon' => '🧪'],
                    ['route' => 'pokemon.index', 'label' => 'Poke API', 'icon' => '👾'],
                    ['route' => 'controles', 'label' => 'Controladores', 'icon' => '🎮'],
                ];
            @endphp

            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                    class="group flex items-center justify-between h-16 px-6 bg-white border-2 border-slate-800 text-slate-800 font-black rounded-2xl hover:bg-slate-900 hover:text-white hover:translate-y-[-2px] hover:shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] transition-all duration-200">
                    <span class="flex items-center gap-3">
                        <span class="text-lg group-hover:scale-110 transition-transform">{{ $link['icon'] }}</span>
                        {{ $link['label'] }}
                    </span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                            d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            @endforeach
        </div>

        <div class="mt-10 pt-8 border-t-2 border-slate-100 flex flex-col items-center">
            <span class="text-[10px] uppercase tracking-[0.3em] text-slate-400 font-black">Laravel Learning
                Journey</span>
        </div>
    </div>

</body>
