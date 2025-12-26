<x-app-layout>
<x-slot name="header">
<h2 class="font-semibold text-2xl text-gray-800 leading-tight">
Directorio de Docentes
</h2>
</x-slot>

<div class="py-8 md:py-12 bg-gray-50">
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
<div class="bg-white shadow-xl sm:rounded-2xl p-6 md:p-8">

<div class="flex items-center justify-between mb-6 border-b pb-3">
    <h3 class="text-2xl font-bold text-gray-900">Profesores Registrados en el Sistema</h3>
    <a href="{{ route('evaluations.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition duration-150 shadow-md">
        Ir a Evaluar
    </a>
</div>

<p class="mb-6 text-gray-600">
    A continuación se muestra el listado de todos los docentes que forman parte de la institución.
</p>

{{-- TABLA DE DOCENTES --}}
<div class="overflow-x-auto border border-gray-200 rounded-xl shadow-md">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-1/3">Nombre del Docente</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-1/3 hidden sm:table-cell">Correo Electrónico</th>
                {{-- Título de la columna corregido para ser más descriptivo --}}
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-1/6">Cursos Asociados</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
            
            {{-- **IMPORTANTE:** Aquí se usa la variable $teachers enviada desde el controlador. --}}
            @forelse ($teachers as $teacher)
                <tr class="hover:bg-indigo-50/50 transition duration-100">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $teacher->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 hidden sm:table-cell">{{ $teacher->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        {{-- Botón mejor estilizado para ver los cursos --}}
                        <a href="{{ route('evaluations.index', ['teacher_id' => $teacher->id]) }}" class="inline-flex items-center px-3 py-1 bg-indigo-50 border border-indigo-300 rounded-md font-semibold text-xs text-indigo-700 uppercase tracking-widest hover:bg-indigo-100 transition duration-150 shadow-sm">
                            Ver Cursos (Evaluar)
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-md font-medium text-gray-500">
                        No hay docentes registrados disponibles.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


</div>
</div>
</div>

</x-app-layout>