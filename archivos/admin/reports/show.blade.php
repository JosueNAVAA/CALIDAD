
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reportes de Evaluaciones
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-8 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Evaluación del Curso: {{ $evaluation->course->name }}</h3>
                        <p class="text-sm text-gray-600">
                            <strong>Evaluado por:</strong> {{ $evaluation->user->name }} ({{ $evaluation->user->email }})<br>
                            <strong>Impartido por:</strong> {{ $evaluation->course->teacher->name }}<br>
                            <strong>Fecha:</strong> {{ $evaluation->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    
                    <h4 class="text-md font-medium text-gray-900 mb-4">Desglose de Puntuaciones</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Métrica</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Puntuación</th>
                                      </tr>
                                      </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($evaluation->results as $result)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $result->metric->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span class="text-yellow-400">
                                                    @if($i <= $result->score)
                                                        &#9733; 
                                                    @else
                                                        &#9734; 
                                                    @endif
                                                </span>
                                            @endfor
                                            <span class="ml-2">({{ $result->score }}/5)</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    
                    <div class="mt-6 text-right">
                        <h4 class="text-lg font-medium text-gray-900">Puntuación Promedio Final:
                            @php
                                $averageScore = $evaluation->results->avg('score');
                            @endphp
                            <span class="text-2xl font-bold text-indigo-600">{{ number_format($averageScore, 1) }} / 5.0</span>
                        </h4> 
                    </div>

                    
                    @if($evaluation->comments)
                        <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                            <h4 class="text-md font-medium text-blue-900 mb-2">Comentarios del Evaluador:</h4>
                            <p class="text-sm text-blue-700">{{ $evaluation->comments }}</p>
                        </div>
                    @endif

                    
                    <div class="mt-6">
                        <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-800 focus:outline-none focus:border-gray-800 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                            Volver a la Lista
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>