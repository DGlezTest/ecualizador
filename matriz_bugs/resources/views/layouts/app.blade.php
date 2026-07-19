<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matriz de Bugs</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen font-sans">

    <!-- HEADER / MENU DE NAVEGACION GLOBAL -->
    <header class="bg-gray-800 border-b border-gray-700 shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
        
            <!-- LOGO O NOMBRE DEL SISTEMA -->
            <div class="flex items-center space-x-2">
                <span class="text-xl font-black text-red-500 tracking-wider">🪲 MATRIZ</span>
                <span class="text-xs bg-gray-700 text-gray-400 px-2 py-0.5 rounded font-mono">v1.0</span>
            </div>

            <!-- ENLACES DE NAVEGACION (Actualizados a singular) -->
             <nav class="flex items-center space-x-6">
                <a href="{{ route('bug.index') }}"
                   class="{{ request()->routeIs('bug.index') ? 'text-red-500 font-bold border-b-2 border-red-500' : 'text-gray-300 hover:text-white' }} pb-1 text-sm transition">
                    📊 ver matriz
                </a>

                <a href="{{ route('bug.create') }}"
                   class="{{ request()->routeIs('bug.create') ? 'text-red-500 font-bold border-b-2 border-red-500' : 'text-gray-300 hover:text-white' }} pb-1 text-sm transition">
                    ➕ reportar bug
                </a>

                <span class="text-gray-600">|</span>
                <!-- Ahora mostramos el nombre del usuario logueado dinámicamente -->
                <span class="text-xs text-gray-400 italic font-medium">{{ Auth::user()->name }}</span>
             </nav>

        </div>
    </header>

    <!-- CONTENIDO DINAMICO DE LAS VISTAS -->
    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>
</body> 
</html>