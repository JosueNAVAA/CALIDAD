
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Evaluar Curso
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Evaluando: {{ $course->name }}</h3>
                    <p class="text-sm text-gray-600 mb-6">Impartido por: {{ $course->teacher->name }}</p>

                    <form method="POST" action="{{ route('evaluations.store') }}">
                        @csrf
                        <!-- Campo oculto para saber qué curso se está evaluando -->
                        <input type="hidden" name="course_id" value="{{ $course->id }}">

                        <!-- Iteramos sobre cada métrica para crear un campo de puntuación -->
                        @foreach ($metrics as $metric)
                            <div class="mb-6 p-4 border border-gray-200 rounded-lg">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ $metric->name }}
                                </label>
                                <p class="text-xs text-gray-500 mb-3">{{ $metric->description }}</p>
                                
                                <!-- Campo de puntuación de 1 a 5 -->
                                <div class="flex items-center space-x-4">
                                    <span class="text-sm text-gray-600">Puntuación:</span>
                                    <input type="number" name="scores[{{ $metric->id }}]" min="1" max="5" class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                    <span class="text-xs text-gray-500">(1 = Muy bajo, 5 = Muy alto)</span>
                                </div>
                            </div>
                        @endforeach

                        <!-- Campo para comentarios generales -->
                        <div class="mb-6">
                            <label for="comments" class="block text-sm font-medium text-gray-700 mb-2">Comentarios Adicionales (Opcional)</label>
                            <textarea id="comments" name="comments" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Añade cualquier comentario o sugerencia aquí...">{{ old('comments') }}</textarea>
                        </div>

                        <!-- Botón de Envío -->
                        <div class="flex items-center justify-end">
                            <a href="{{ route('evaluations.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-400 focus:outline-none focus:border-gray-400 focus:ring focus:ring-gray-200 disabled:opacity-25 transition mr-2">
                                Cancelar
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:border-indigo-800 focus:ring focus:ring-indigo-300 disabled:opacity-25 transition">
                                Enviar Evaluación
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>