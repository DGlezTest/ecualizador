@extends('layouts.app')

@section('content')
<div class="w-full text-gray-100 font-mono">
    
    <div class="h-[2px] w-full bg-gradient-to-r from-red-500 via-purple-600 to-blue-500 mb-6 rounded"></div>

    <div class="flex flex-col md:flex-row md:space-x-8">
        <!-- FORMULARIO DE ALTA -->
        <div class="w-full md:w-1/3 mb-8 md:mb-0">
            <div class="flex items-center space-x-2 mb-4 pb-2 border-b border-gray-800">
                <span class="text-base">👤</span>
                <h2 class="text-sm font-bold text-white uppercase tracking-wider">Registrar Usuario</h2>
            </div>

            <form action="{{ route('usuarios.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Nombre</label>
                    <input type="text" name="name" required placeholder="Nombre completo"
                        class="w-full bg-gray-950 text-gray-200 border border-gray-700 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 shadow-inner placeholder:text-gray-650">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Email corporativo</label>
                    <input type="email" name="email" required placeholder="correo@empresa.com"
                        class="w-full bg-gray-950 text-gray-200 border border-gray-700 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 shadow-inner placeholder:text-gray-650">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full bg-gray-950 text-gray-200 border border-gray-700 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 shadow-inner placeholder:text-gray-650">
                </div>
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white font-bold px-4 py-1.5 rounded-lg text-xs transition uppercase tracking-wider">
                    Agregar Miembro
                </button>
            </form>
        </div>

        <!-- LISTADO DE USUARIOS ACTIVAS -->
        <div class="w-full md:w-2/3">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-800">
                <div class="flex items-center space-x-2">
                    <span class="text-base">📋</span>
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider">Equipo en la Plataforma</h2>
                </div>
            </div>

            <div class="w-full overflow-hidden">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="text-gray-400 uppercase border-b border-gray-700 bg-gray-950/40">
                            <th class="py-2.5 px-4 w-12 text-center">ID</th>
                            <th class="py-2.5 px-4">Nombre</th>
                            <th class="py-2.5 px-4">Email</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/80">
                        @foreach($usuarios as $u)
                            <tr class="hover:bg-gray-950/30 transition">
                                <td class="py-2.5 px-4 font-bold text-red-400 text-center">#{{ $u->id }}</td>
                                <td class="py-2.5 px-4 font-bold text-white">{{ $u->name }}</td>
                                <td class="py-2.5 px-4 text-gray-400 font-mono">{{ $u->email }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection