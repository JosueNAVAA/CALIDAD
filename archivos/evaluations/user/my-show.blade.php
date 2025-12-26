<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalle de mi Evaluación
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-8 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Evaluación del Curso: {{ $evaluation->course->name }}</h3>
                        <p class="text-sm text-gray-600">
                            <strong>Impartido por:</strong> {{ $evaluation->course->teacher->name }}<br>
                            <strong>Fecha de Evaluación:</strong> {{ $evaluation->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <h4 class="text-md font-medium text-gray-900 mb-4">Desglose de Puntuaciones por Métrica (1 es la más baja, 5 es la más alta)</h4>
                    
                    <div class="overflow-x-auto mb-6">
                        <table class="min-w-full divide-y divide-gray-200 border border-gray-200 rounded-lg">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Métrica Evaluada</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tu Puntuación</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($evaluation->results as $result)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $result->metric->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-indigo-600">
                                            {{ $result->score }} / 5
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8 p-4 bg-indigo-50 rounded-lg text-center">
                        <h4 class="text-lg font-medium text-indigo-900">Tu Puntuación Promedio:
                            @php
                                $averageScore = $evaluation->results->avg('score');
                            @endphp
                            <span class="text-3xl font-extrabold text-indigo-700 block mt-1">{{ number_format($averageScore, 1) }} / 5.0</span>
                        </h4>
                    </div>

                    {{-- Comentarios --}}
                    @if($evaluation->comments)
                        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                            <h4 class="text-md font-medium text-blue-900 mb-2">Tus Comentarios Adicionales:</h4>
                            <p class="text-sm text-blue-700 italic">{{ $evaluation->comments }}</p>
                        </div>
                    @else
                        <div class="mt-6 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                            <p class="text-sm text-gray-600">No se proporcionaron comentarios adicionales para esta evaluación.</p>
                        </div>
                    @endif

                    <div class="mt-6">
                        <a href="{{ route('user.evaluations.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                            Volver a Mis Evaluaciones
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>