@extends('layouts.app')

@section('content')
<div class="w-full text-gray-100 font-mono flex justify-center py-6">
    <div class="w-full max-w-xl bg-gray-900 border border-gray-700/60 rounded-xl p-8 shadow-2xl relative overflow-hidden">
        
        <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-red-500 via-purple-600 to-blue-500"></div>

        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-800">
            <div class="flex items-center space-x-2">
                <span class="text-xl text-red-500">🪲</span>
                <h2 class="text-base font-bold text-white uppercase tracking-wider">Reportar Nuevo Fallo</h2>
            </div>
            <span class="text-[10px] bg-gray-950 text-gray-400 px-2 py-0.5 rounded border border-gray-750">MODE: BUG_TRACKER</span>
        </div>

        <!-- Manejo Profesional de Errores Visuales -->
        @if ($errors->any())
            <div class="mb-5 p-4 bg-red-950/40 border border-red-800 text-red-200 text-xs rounded-lg font-sans">
                <div class="font-bold mb-1 flex items-center space-x-1">
                    <span>⚠️</span> <span>Excepciones encontradas al procesar:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 opacity-90 font-mono text-[11px]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('bug.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="proyecto" class="flex items-center space-x-1.5 text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">
                    <span>📁</span> <span>Proyecto</span>
                </label>
                <input type="text" name="proyecto" id="proyecto" required value="{{ old('proyecto') }}" placeholder="Ej. player-audiovideopro"
                    class="w-full bg-gray-950 text-gray-200 border border-gray-700 rounded-lg px-4 py-2 text-xs focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition shadow-inner placeholder:text-gray-600">
            </div>

            <div>
                <label for="titulo" class="flex items-center space-x-1.5 text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">
                    <span>🏷️</span> <span>Título del Fallo</span>
                </label>
                <input type="text" name="titulo" id="titulo" required value="{{ old('titulo') }}" placeholder="Breve descripción del problema"
                    class="w-full bg-gray-950 text-gray-200 border border-gray-700 rounded-lg px-4 py-2 text-xs focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition shadow-inner placeholder:text-gray-600">
            </div>

            <div>
                <label for="pasos_reproducir" class="flex items-center space-x-1.5 text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">
                    <span>🔄</span> <span>Pasos para reproducir</span>
                </label>
                <textarea name="pasos_reproducir" id="pasos_reproducir" rows="4" required placeholder="1. Abrir reproductor&#10;2. Cargar video MP4..."
                    class="w-full bg-gray-950 text-gray-200 border border-gray-700 rounded-lg px-4 py-2 text-xs focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition shadow-inner placeholder:text-gray-600 resize-y leading-relaxed">{{ old('pasos_reproducir') }}</textarea>
            </div>

            <div>
                <label for="link" class="flex items-center space-x-1.5 text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">
                    <span>🔗</span> <span>Link Relacionado <span class="text-[10px] text-gray-500 font-normal">(Opcional)</span></span>
                </label>
                <input type="url" name="link" id="link" value="{{ old('link') }}" placeholder="https://github.com/..."
                    class="w-full bg-gray-950 text-gray-200 border border-gray-700 rounded-lg px-4 py-2 text-xs focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition shadow-inner placeholder:text-gray-600">
            </div>

            <div>
                <label for="evidencia" class="flex items-center space-x-1.5 text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">
                    <span>📸</span> <span>Evidencia / Captura <span class="text-[10px] text-gray-500 font-normal">(Opcional)</span></span>
                </label>
                <div class="relative w-full bg-gray-950 border border-gray-700 rounded-lg px-3 py-1.5 flex items-center">
                    <input type="file" name="evidencia" id="evidencia"
                        class="w-full text-xs text-gray-400 focus:outline-none file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-bold file:bg-gray-800 file:text-gray-200 hover:file:bg-gray-700 cursor-pointer">
                </div>
            </div>

            <input type="hidden" name="status" value="Nuevo">

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('bug.index') }}" class="bg-gray-800 hover:bg-gray-750 text-gray-300 font-bold px-5 py-2 rounded-lg text-xs transition border border-gray-700 flex items-center space-x-1">
                    <span>Cancel</span>
                </a>
                <button type="submit" class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-500 hover:to-red-600 text-white font-bold px-6 py-2 rounded-lg text-xs transition shadow-lg tracking-wider uppercase">
                    Guardar Reporte
                </button>
            </div>
        </form>
    </div>
</div>
@endsection