<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arquitectura de Clases en Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 min-h-screen flex items-center justify-center p-6 text-slate-300">

    <div class="max-w-2xl w-full bg-slate-900 rounded-3xl shadow-2xl overflow-hidden border border-slate-800">

        <div class="bg-slate-800 px-6 py-4 flex items-center justify-between border-b border-slate-700">
            <div class="flex gap-2">
                <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                <div class="w-3 h-3 rounded-full bg-amber-500/50"></div>
                <div class="w-3 h-3 rounded-full bg-emerald-500/50"></div>
            </div>
            <span class="text-xs font-mono text-indigo-400 uppercase tracking-widest">CONTROLLERArchitecture.php</span>
        </div>

        <div class="p-8">
            <h1 class="text-3xl font-bold text-white mb-2">
                Manejo de <span
                    class="text-indigo-500 font-mono italic underline decoration-indigo-800">Controladores</span>
            </h1>
            <p class="text-slate-500 mb-8">
                Estructurando lógica y Manejo de Rutas de Controladores.
            </p>

            <div class="space-y-4 font-mono text-sm">

                <div
                    class="group p-6 bg-slate-950/50 rounded-2xl border border-slate-800 hover:border-indigo-500/50 transition-all duration-300 shadow-xl">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-medium tracking-wide">
                            <span class="text-purple-400">Creación Lógica</span>
                            <span class="text-yellow-400 ml-1">con Comandos</span>
                        </h3>
                        <span
                            class="text-[10px] uppercase tracking-wider bg-indigo-900/30 text-indigo-400 px-2.5 py-1 rounded-md border border-indigo-800/50">
                            Commands
                        </span>
                    </div>

                    <div class="bg-slate-900/80 rounded-lg p-4 border border-slate-800/50 font-mono text-[13px] mb-4">
                        <div class="text-slate-500 italic">
                            <span class="text-indigo-500/70 mr-2">$</span>php artisan make:controller NombreControlador
                            --resource
                        </div>
                    </div>

                    <div class="space-y-2">
                        <p class="text-slate-400 text-xs leading-relaxed">
                            Genera automáticamente métodos estándar como <span
                                class="text-indigo-300 font-mono">index()</span>,
                            <span class="text-indigo-300 font-mono">store()</span> y <span
                                class="text-indigo-300 font-mono">show()</span>.
                        </p>
                        <p class="text-slate-500 text-[11px] italic border-t border-slate-800/50 pt-2">
                            Mantiene una estructura predecible y profesional para cualquier desarrollador.
                        </p>
                    </div>
                </div>
                <div
                    class="group p-6 bg-slate-950/50 rounded-2xl border border-slate-800 hover:border-emerald-500/50 transition-all duration-300 shadow-xl">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-medium tracking-wide">
                            <span class="text-purple-400">Inyección de</span>
                            <span class="text-emerald-400">Dependencias</span>
                            <span class="text-slate-400 text-xs ml-1">with Commands</span>
                        </h3>
                        <span
                            class="text-[10px] uppercase tracking-wider bg-emerald-900/30 text-emerald-400 px-2.5 py-1 rounded-md border border-emerald-800/50">
                            Structure
                        </span>
                    </div>

                    <div
                        class="bg-slate-900/80 rounded-lg p-4 border border-slate-800/50 font-mono text-[13px] leading-relaxed">
                        <div class="text-slate-500 mb-3 pb-2 border-b border-slate-800/50">
                            <span class="text-emerald-500/70 mr-2">$</span>php artisan make:request StorePostRequest
                        </div>

                        <div class="space-y-1">
                            <p class="text-purple-400">public function <span
                                    class="text-blue-400">store</span>(StorePostRequest $request)</p>
                            <p class="text-slate-500 ml-4 italic">// Los datos ya han sido validados</p>
                            <p class="text-slate-300 ml-4">
                                Post::<span class="text-emerald-400">create</span>($request-><span
                                    class="text-emerald-400">validated</span>());
                            </p>
                            <p class="text-slate-300 ml-4">
                                <span class="text-pink-400">return</span> redirect()->route(<span
                                    class="text-amber-200">'posts.index'</span>);
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    class="group p-6 bg-slate-950/50 rounded-2xl border border-slate-800 hover:border-amber-500/50 transition-all duration-300 shadow-xl">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-medium tracking-wide">
                            <span class="text-purple-400">Registro de Rutas</span>
                            <span class="text-amber-400 ml-1">vía Controller</span>
                        </h3>
                        <span
                            class="text-[10px] uppercase tracking-wider bg-amber-900/30 text-amber-400 px-2.5 py-1 rounded-md border border-amber-800/50">
                            Routing And Sintax
                        </span>
                    </div>

                    <p class="text-slate-400 text-xs leading-relaxed mb-4">
                        Es el <strong class="text-slate-300 shadow-sm">puente</strong> que conecta una URL con la lógica
                        de tu controlador. Sin una ruta, tu código es inaccesible para el usuario.
                    </p>

                    <div class="bg-slate-900/80 rounded-lg p-4 border border-slate-800/50 font-mono text-[12px]">
                        <div
                            class="flex items-center text-slate-500 text-[10px] uppercase mb-2 border-b border-slate-800/40 pb-1">
                            <span class="mr-2">📁 routes/web.php</span>
                        </div>
                        <p class="text-slate-300">
                            <span class="text-amber-500">Route</span>::<span class="text-blue-400">get</span>(
                            <span class="text-emerald-400">'/perfil/{id}'</span>,
                            [<span class="text-purple-400">UserController</span>::class, <span
                                class="text-emerald-400">'show'</span>]
                            );
                        </p>
                    </div>

                    <p class="mt-3 text-[11px] text-slate-500 italic">
                        Define el destino en <span
                            class="text-amber-500/70 underline decoration-amber-500/20">web.php</span> o <span
                            class="text-amber-500/70 underline decoration-amber-500/20">api.php</span>.
                    </p>
                </div>
            </div>

            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                <button
                    class="flex-1 px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-900/40 active:scale-95">
                    Volver a Arquitectura
                </button>
                <button
                    class="flex-1 px-6 py-3 bg-slate-800 hover:bg-slate-700 text-indigo-300 font-bold rounded-xl transition-all border border-slate-700">
                    <a href="https://laravel.com/docs/11.x/container" target="_blank" class="block">Inyección de
                        Dependencias</a>
                </button>
            </div>
            <div class="flex items-center justify-start p-4">
                <a href="{{ route('hola') }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Regresar al inicio
                </a>
            </div>

        </div>

    </div>

</body>

</html>
