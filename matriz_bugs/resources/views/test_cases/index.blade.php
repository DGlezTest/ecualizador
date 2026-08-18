<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Matriz de Pruebas
            </h2>
            <div class="space-x-2">
                <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    📥 Importar Excel
                </button>
                <a href="{{ route('test-cases.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Nuevo Caso
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead class="uppercase tracking-wider border-b-2 border-gray-200 bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-6 py-4">ID Caso</th>
                                <th class="px-6 py-4">Módulo</th>
                                <th class="px-6 py-4">Descripción</th>
                                <th class="px-6 py-4">Prioridad</th>
                                <th class="px-6 py-4">Estatus</th>
                                <th class="px-6 py-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($testCases as $case)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="px-6 py-4 font-bold text-gray-500">{{ $case->case_id }}</td>
                                    <td class="px-6 py-4 font-medium">{{ $case->module->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4 truncate max-w-xs" title="{{ $case->description }}">{{ $case->description }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold 
                                            {{ $case->priority == 'Crítico' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $case->priority }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">
                                            {{ $case->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center space-x-2">
                                        <button class="text-green-600 hover:underline font-medium">✓ Pasó</button>
                                        <button class="text-red-600 hover:underline font-medium">✗ Falló</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No hay casos de prueba en la matriz.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>