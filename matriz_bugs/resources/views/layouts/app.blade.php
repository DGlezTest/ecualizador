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

                <!-- CONTROLADOR VISUAL DE NOTIFICACIONES -->
<div class="relative inline-flex items-center mr-4 font-mono text-xs" id="noti-dropdown-container">
    <button type="button" id="noti-btn" class="relative text-gray-400 hover:text-white transition focus:outline-none">
        <span>🔔</span>
        @if(auth()->user()->unreadNotifications->count() > 0)
            <span id="noti-badge" class="absolute -top-1.5 -right-1.5 bg-red-600 text-white font-bold text-[9px] w-3.5 h-3.5 rounded-full flex items-center justify-center animate-pulse">
                {{ auth()->user()->unreadNotifications->count() }}
            </span>
        @endif
    </button>

    <!-- Caja Flotante de Notificaciones (Estilo Consola) -->
    <div id="noti-box" class="hidden absolute right-0 top-6 w-72 bg-gray-950 border border-gray-700 rounded-lg shadow-2xl z-50 p-3 text-[11px]">
        <div class="font-bold border-b border-gray-800 pb-1.5 mb-2 text-gray-400 flex justify-between items-center">
            <span>SISTEMA DE ALERTAS</span>
            <button type="button" id="clear-noti-btn" class="text-blue-400 hover:underline text-[9px] uppercase font-bold">Marcar como leído</button>
        </div>
        <div class="max-h-48 overflow-y-auto space-y-2" id="noti-list">
            @forelse(auth()->user()->unreadNotifications as $n)
                <div class="p-2 bg-gray-900 border border-gray-800 rounded">
                    <span class="text-red-400 font-bold">[{{ $n->data['proyecto'] }}]</span> 
                    <p class="text-gray-300 mt-0.5">{{ $n->data['mensaje'] }} en '#{{ $n->data['bug_id'] }} - {{ $n->data['titulo'] }}'</p>
                </div>
            @empty
                <p class="text-gray-650 text-center py-4">0 alertas pendientes.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
// Lógica para desplegar e interactuar con la campana
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('noti-btn');
    const box = document.getElementById('noti-box');
    const clearBtn = document.getElementById('clear-noti-btn');
    const badge = document.getElementById('noti-badge');

    if(btn) {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            box.classList.toggle('hidden');
        });
    }

    document.addEventListener('click', () => box && box.classList.add('hidden'));

    if(clearBtn) {
        clearBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            try {
                const response = await fetch("{{ route('notifications.read') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                });
                if (response.ok) {
                    if(badge) badge.remove();
                    document.getElementById('noti-list').innerHTML = '<p class="text-gray-655 text-center py-4">0 alertas pendientes.</p>';
                }
            } catch (error) {
                console.error(error);
            }
        });
    }
});     
</script>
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