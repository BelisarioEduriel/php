<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prácticas de Funciones en Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 min-h-screen flex items-center justify-center p-6 text-slate-300">

    <div class="max-w-2xl w-full bg-slate-900 rounded-3xl shadow-2xl overflow-hidden border border-slate-800">
        
        <div class="bg-slate-800 px-6 py-4 flex items-center justify-between border-b border-slate-700">
            <div class="flex gap-2">
                <div class="w-3 h-3 rounded-full bg-slate-600"></div>
                <div class="w-3 h-3 rounded-full bg-slate-600"></div>
                <div class="w-3 h-3 rounded-full bg-slate-600"></div>
            </div>
            <span class="text-xs font-mono text-indigo-400 uppercase tracking-widest">LogicHandler.php</span>
        </div>

        <div class="p-8">
            <h1 class="text-3xl font-bold text-white mb-2">
                Prácticas de <span class="text-indigo-500 font-mono italic underline decoration-indigo-800">Funciones</span>
            </h1>
            <p class="text-slate-500 mb-8">
                Definiendo lógica de negocio y métodos reutilizables.
            </p>

            <div class="space-y-4 font-mono text-sm">
                
                <div class="group p-5 bg-slate-950/50 rounded-2xl border border-slate-800 hover:border-indigo-500/50 transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-purple-400">public function <span class="text-yellow-400">index</span>()</span>
                        <span class="text-[10px] bg-indigo-900/30 text-indigo-400 px-2 py-0.5 rounded-full border border-indigo-800/50">Controlador</span>
                    </div>
                    <p class="text-slate-600 text-xs italic">// Retorna la vista principal</p>
                </div>

                <div class="group p-5 bg-slate-950/50 rounded-2xl border border-slate-800 hover:border-indigo-500/50 transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-purple-400">public function <span class="text-yellow-400">store</span>(Request $request)</span>
                        <span class="text-[10px] bg-emerald-900/30 text-emerald-400 px-2 py-0.5 rounded-full border border-emerald-800/50">Validación</span>
                    </div>
                    <p class="text-slate-600 text-xs italic">// Procesa y guarda nuevos datos</p>
                </div>

                <div class="group p-5 bg-slate-950/50 rounded-2xl border border-slate-800 hover:border-indigo-500/50 transition-all duration-300">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-purple-400 text-sm">protected function <span class="text-yellow-400">calculateTax</span>($p)</span>
                        <span class="text-[10px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded-full border border-slate-700">Helper</span>
                    </div>
                    <p class="text-slate-600 text-xs italic">// Lógica interna de cálculos</p>
                </div>

            </div>

            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                <button class="flex-1 px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-900/40 active:scale-95">
                    <a href="{{ route('practicas') }}" class="block">Volver a Prácticas</a>
                </button>
                <button class="flex-1 px-6 py-3 bg-slate-800 hover:bg-slate-700 text-indigo-300 font-bold rounded-xl transition-all border border-slate-700">
                    <a href="https://laravel.com/docs/12.x/controllers" target="_blank" class="block">Ver Documentación</a>
                </button>
            </div>
        </div>
        
    </div>

</body>
</html>