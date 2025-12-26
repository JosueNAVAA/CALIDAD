<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mis Evaluaciones Realizadas
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-6">Historial de Evaluaciones</h3>

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- BLOQUE DE BOTONES DE ACCIÓN (INCLUYE BOTÓN PROFESORES) --}}
                    <div class="mb-6 flex justify-between items-center">
                        <a href="{{ route('user.teachers.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H2v-2a3 3 0 015.356-1.857M12 12a3 3 0 100-6 3 3 0 000 6zm0 2a6 6 0 100-12 6 6 0 000 12z" />
                            </svg>
                            Ver Profesores
                        </a>

                        {{-- FORMULARIO DE BÚSQUEDA (NUEVO) --}}
                        <form method="GET" action="{{ route('user.evaluations.index') }}" class="flex items-center space-x-2">
                            <input type="text" name="search" placeholder="Buscar curso o docente..." value="{{ $search ?? '' }}"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm p-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 transition ease-in-out duration-150">
                                Buscar
                            </button>
                            @if ($search)
                                <a href="{{ route('user.evaluations.index') }}" class="inline-flex items-center px-3 py-2 text-sm text-gray-500 hover:text-gray-700">
                                    X Limpiar
                                </a>
                            @endif
                        </form>
                        {{-- FIN FORMULARIO DE BÚSQUEDA --}}

                    </div>
                    {{-- FIN BLOQUE DE BOTONES --}}


                    {{-- BLOQUE DE RESUMEN DE ACTIVIDAD (ACTUALIZADO CON PROMEDIO) --}}
                    <div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                        {{-- Tarjeta 1: Total de Evaluaciones --}}
                        <div class="p-4 bg-gray-100 rounded-lg border border-gray-200">
                            <p class="text-sm font-semibold text-gray-600">Total de Evaluaciones</p>
                            <p class="text-2xl font-bold text-indigo-700">{{ $allEvaluations->count() }}</p>
                        </div>
                        
                        {{-- Tarjeta 2: Promedio Global (NUEVO) --}}
                        <div class="p-4 bg-gray-100 rounded-lg border border-gray-200">
                            <p class="text-sm font-semibold text-gray-600">Promedio Global (1-5)</p>
                            <p class="text-2xl font-bold text-green-600">
                                @if (is_numeric($overallAverage))
                                    {{ number_format($overallAverage, 2) }} / 5.0
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>
                        
                        {{-- Tarjeta 3: Última Evaluación Realizada --}}
                        <div class="p-4 bg-gray-100 rounded-lg border border-gray-200 col-span-2">
                            <p class="text-sm font-semibold text-gray-600">Última Evaluación Realizada</p>
                            @if ($lastEvaluation)
                                <p class="text-md font-bold text-gray-800">
                                    {{ $lastEvaluation->course->name }} ({{ $lastEvaluation->course->teacher->name }})
                                </p>
                                <p class="text-sm text-gray-500">
                                    Fecha: {{ $lastEvaluation->created_at->format('d/m/Y') }}
                                </p>
                            @else
                                <p class="text-md font-medium text-gray-800">No hay evaluaciones registradas.</p>
                            @endif
                        </div>
                    </div>
                    {{-- FIN BLOQUE DE RESUMEN --}}


                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Curso Evaluado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Docente</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de Evaluación</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($evaluations as $evaluation)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $evaluation->course->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $evaluation->course->teacher->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $evaluation->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <a href="{{ route('user.evaluations.show', $evaluation) }}" 
                                               class="inline-flex items-center px-2 py-1 bg-indigo-600 border border-transparent rounded-md text-xs font-medium text-white uppercase tracking-widest hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                                                <img src="{{ asset('images/detalles.png') }}" alt="Ver Detalle" class="h-5 w-5">
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                                            @if ($search)
                                                No se encontraron evaluaciones que coincidan con "{{ $search }}".
                                            @else
                                                Aún no has realizado ninguna evaluación.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    {{-- ENLACES DE PAGINACIÓN --}}
                    <div class="mt-4">
                        {{ $evaluations->links() }}
                    </div>
                    {{-- FIN ENLACES DE PAGINACIÓN --}}

                </div>
            </div>
        </div>
    </div>
</x-app-layout>