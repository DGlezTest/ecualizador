<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Nuevo Caso de Prueba
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('test-cases.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <!-- ID y Prioridad -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">ID del Caso (Ej. RPI-FW-005)</label>
                            <input type="text" name="case_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Prioridad</label>
                            <select name="priority" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option>Crítico</option>
                                <option>Alto</option>
                                <option>Medio</option>
                                <option>Bajo</option>
                            </select>
                        </div>

                        <!-- Catálogos dinámicos -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Dispositivo</label>
                            <select name="device_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @foreach($devices as $device)
                                    <option value="{{ $device->id }}">{{ $device->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Módulo</label>
                            <select name="module_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @foreach($modules as $module)
                                    <option value="{{ $module->id }}">{{ $module->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Técnica oculta la mitad del espacio -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Técnica</label>
                            <select name="technique" class="mt-1 block w-1/2 rounded-md border-gray-300 shadow-sm" required>
                                <option>Funcional</option>
                                <option>Seguridad</option>
                                <option>Regresión</option>
                            </select>
                        </div>
                    </div>

                    <!-- Áreas de texto -->
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Descripción</label>
                            <textarea name="description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Precondiciones</label>
                            <textarea name="preconditions" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pasos a reproducir</label>
                            <textarea name="steps" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Resultado Esperado</label>
                            <textarea name="expected_result" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('test-cases.index') }}" class="bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded mr-2">Cancelar</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Guardar Caso
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>