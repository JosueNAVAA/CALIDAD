

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Cursos Disponibles para Inscripción
        </h2>
    </x-slot>

    <div class="py-8 md:py-12 bg-gray-50">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-2xl p-6 md:p-8">

                <div class="flex items-center justify-between mb-6 border-b pb-3">
                    <h3 class="text-2xl font-bold text-gray-900">Catálogo de Cursos</h3>
                    <a href="{{ route('user.evaluations.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition duration-150 shadow-md">
                        Ver Mis Evaluaciones
                    </a>
                </div>

                
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif
            
                <p class="mb-6 text-gray-600">
                    Selecciona un curso para inscribirte. El estado de tu inscripción se muestra en la última columna.
                </p>
            
                <div class="overflow-x-auto border border-gray-200 rounded-xl shadow-md">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-1/3">Curso</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-1/4 hidden sm:table-cell">Docente</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-1/6">Precio</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider w-1/6">Estado / Acción</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($courses as $course)
                                
                                @if ($subscribedCourseIds->contains($course->id))
                                    
                                    <tr class="hover:bg-indigo-50/50 transition duration-100">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $course->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 hidden sm:table-cell">{{ $course->teacher->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $course->price > 0 ? 'text-green-600' : 'text-gray-500' }}">
                                            @if ($course->price > 0)
                                                ${{ number_format($course->price, 2) }}
                                            @else
                                                Gratis
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <span class="inline-flex items-center px-3 py-1 bg-blue-500 rounded-md font-semibold text-xs text-white uppercase shadow-sm">
                                                &#10003; Inscrito
                                            </span>
                                        </td>
                                    </tr>
                                @else
                                  
                                    <tr class="hover:bg-indigo-50/50 transition duration-100">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $course->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 hidden sm:table-cell">{{ $course->teacher->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $course->price > 0 ? 'text-green-600' : 'text-gray-500' }}">
                                            @if ($course->price > 0)
                                                ${{ number_format($course->price, 2) }}
                                            @else
                                                Gratis
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-3 py-1 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition duration-150 shadow-sm">
                                                    Inscribirse Ahora
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-md font-medium text-gray-500">
                                        No hay cursos disponibles para inscripción en este momento.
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