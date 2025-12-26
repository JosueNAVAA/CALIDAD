<x-app-layout>
<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
Gestión de Métricas
</h2>
</x-slot>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-medium text-gray-900">Listado de Métricas de Evaluación</h3>
                    <a href="{{ route('admin.metrics.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                        Añadir Métrica
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($metrics as $metric)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $metric->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $metric->description ?? 'Sin descripción' }}</td>
                                    
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-900 space-x-2"> 
                                        
                                       
                                        <a href="{{ route('admin.metrics.edit', $metric) }}" 
                                           title="Editar Métrica" 
                                           class="inline-block p-1 rounded-md hover:bg-gray-200 transition duration-150">
                                            
                                            <img src="{{ asset('images/edit.png') }}" 
                                                 alt="Editar" 
                                                 style="height: 24px; width: 24px;" 
                                                 class="align-middle">
                                        </a>

                                       
                                        <form method="POST" action="{{ route('admin.metrics.destroy', $metric) }}" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta métrica?');" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Eliminar Métrica" 
                                                    class="p-1 rounded-md hover:bg-gray-200 transition duration-150">
                                                
                                                <img src="{{ asset('images/eliminar.png') }}" 
                                                     alt="Eliminar" 
                                                     style="height: 24px; width: 24px;" 
                                                     class="align-middle">
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">No hay métricas registradas. ¡Añade una para empezar!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>