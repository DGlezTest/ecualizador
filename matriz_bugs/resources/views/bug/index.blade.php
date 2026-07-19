@extends('layouts.app')

@section('content')
<div class="w-full text-gray-100 font-mono">

    <!-- LINEA DE DISEÑO SUPERIOR -->
    <div class="h-[2px] w-full bg-gradient-to-r from-red-500 via-purple-600 to-blue-500 mb-6 rounded"></div>

    <!-- FILTRO POR PROYECTO -->
    <div class="mb-6">
        <form action="{{ route('bug.index') }}" method="GET" class="flex items-center space-x-2">
            <div>
                <label for="proyecto" class="flex items-center space-x-1.5 text-xs font-bold text-gray-400 uppercase tracking-wide mb-2">
                    <span>📁</span> <span>Filtrar por Proyecto</span>
                </label>
                <select name="proyecto" id="proyecto" 
                    class="appearance-none bg-gray-950 text-gray-200 border border-gray-750 rounded-lg px-4 py-1.5 text-xs focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 w-56 cursor-pointer shadow-inner">
                    <option value="" class="bg-gray-950 text-white">Todos los proyectos</option>
                    @foreach($proyectos as $p)
                        <option value="{{ $p }}" {{ $ProyectoFiltrado == $p ? 'selected' : '' }} class="bg-gray-950 text-white">
                            {{ $p }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white font-bold px-4 py-1.5 rounded-lg text-xs transition shadow-md self-end mb-[1px] uppercase tracking-wider">
                Filtrar
            </button>
        </form>
    </div>

    <!-- TABLA DE REGISTROS -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-800">
            <div class="flex items-center space-x-2">
                <span class="text-lg text-red-500">📊</span>
                <h2 class="text-base font-bold text-white tracking-tight uppercase">Registros en la Matriz</h2>
            </div>
            <span class="text-[10px] bg-gray-950 text-gray-400 px-2 py-0.5 rounded border border-gray-750">STATUS: LIVE_STREAM</span>
        </div>

        <div class="w-full overflow-hidden">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="text-gray-400 uppercase border-b border-gray-700 bg-gray-950/40">
                        <th class="py-3 px-4 w-12 text-center">ID</th>
                        <th class="py-3 px-4 w-28">Proyecto</th>
                        <th class="py-3 px-4">Título</th>
                        <th class="py-3 px-4">Pasos</th>
                        <th class="py-3 px-4 w-20 text-center">Link</th>
                        <th class="py-3 px-4 w-28 text-center">Evidencia</th>
                        <th class="py-3 px-4 w-40">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800/80">
                    @forelse ($bugs as $b)
                        <tr class="hover:bg-gray-950/30 transition">
                            <td class="py-3 px-4 font-bold text-red-400 text-center">#{{ $b->id }}</td>
                            <td class="py-3 px-4 font-bold tracking-wide text-white">{{ $b->proyecto }}</td>
                            <td class="py-3 px-4 max-w-[200px] truncate text-gray-300" title="{{ $b->titulo }}">{{ $b->titulo }}</td>
                            <td class="py-3 px-4 max-w-[300px] truncate text-gray-400" title="{{ $b->pasos_reproducir }}">{{ $b->pasos_reproducir }}</td>
                            
                            <!-- LINK -->
                            <td class="py-3 px-4 text-center">
                                @if($b->link)
                                    <a href="{{ $b->link }}" target="_blank" class="text-blue-400 hover:underline">Ver Link</a>
                                @else
                                    <span class="text-gray-600">-</span>
                                @endif
                            </td>
                            
                            <!-- EVIDENCIA CORREGIDA -->
                            <td class="py-3 px-4 text-center">
                                @if($b->evidencia)
                                    <a href="{{ asset('storage/' . $b->evidencia) }}" target="_blank" class="text-green-400 hover:underline inline-flex items-center space-x-1 font-bold">
                                        <span>👁️</span> <span>Ver Evidencia</span>
                                    </a>
                                @else
                                    <span class="text-gray-600">Sin archivo</span>
                                @endif
                            </td>
                            
                            <!-- STATUS ASÍNCRONO -->
                            <td class="py-3 px-4">
                                <div class="inline-flex rounded-lg shadow-md status-container border border-gray-700 overflow-hidden bg-gray-950" data-bug-id="{{ $b->id }}">
                                    <button type="button" data-status="Nuevo"
                                        class="status-btn px-2.5 py-1 text-[10px] font-bold transition
                                        {{ strtolower($b->status) == 'nuevo' ? 'bg-blue-900 text-blue-200' : 'text-gray-500 hover:text-gray-300' }}">
                                        Nuevo
                                    </button>

                                    <button type="button" data-status="En Proceso"
                                        class="status-btn px-2.5 py-1 text-[10px] font-bold border-l border-r border-gray-700 transition
                                        {{ strtolower($b->status) == 'en proceso' ? 'bg-yellow-900 text-yellow-200' : 'text-gray-500 hover:text-gray-300' }}">
                                        Proceso
                                    </button>

                                    <button type="button" data-status="Resuelto"
                                        class="status-btn px-2.5 py-1 text-[10px] font-bold transition
                                        {{ strtolower($b->status) == 'resuelto' ? 'bg-green-950 text-green-300' : 'text-gray-500 hover:text-gray-300' }}">
                                        Resuelto
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-gray-500">No hay ningún bug registrado en la matriz todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.status-btn').forEach(button => {
        button.addEventListener('click', async (e) => {
            const btn = e.currentTarget;
            const container = btn.closest('.status-container');
            const bugId = container.dataset.bugId;
            const newStatus = btn.dataset.status;

            if ((btn.classList.contains('bg-blue-900') && newStatus === 'Nuevo') ||
                (btn.classList.contains('bg-yellow-900') && newStatus === 'En Proceso') ||
                (btn.classList.contains('bg-green-950') && newStatus === 'Resuelto')) {
                return;
            }

            const allButtons = container.querySelectorAll('.status-btn');
            allButtons.forEach(b => {
                b.style.opacity = "0.4";
                b.style.pointerEvents = "none";
            });

            try {
                const response = await fetch(`/bug/${bugId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: newStatus })
                });

                if (!response.ok) throw new Error();
                const data = await response.json();

                if (data.success == 'true' || data.success === true) {
                    allButtons.forEach(b => {
                        const status = b.dataset.status;
                        b.style.opacity = "1";
                        b.style.pointerEvents = "auto";

                        if (status === newStatus) {
                            if (status === 'Nuevo') b.className = "status-btn px-2.5 py-1 text-[10px] font-bold bg-blue-900 text-blue-200";
                            if (status === 'En Proceso') b.className = "status-btn px-2.5 py-1 text-[10px] font-bold border-l border-r border-gray-700 bg-yellow-900 text-yellow-200";
                            if (status === 'Resuelto') b.className = "status-btn px-2.5 py-1 text-[10px] font-bold bg-green-950 text-green-300";
                        } else {
                            b.className = `status-btn px-2.5 py-1 text-[10px] font-bold text-gray-500 hover:text-gray-300 ${
                                status === 'En Proceso' ? 'border-l border-r border-gray-700' : ''
                            }`;
                        }
                    });
                }
            } catch (error) {
                console.error(error);
                alert("Ocurrió un error al intentar cambiar el estado del bug.");
                window.location.reload();
            }
        });
    });
});
</script>
@endsection