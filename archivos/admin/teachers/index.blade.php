<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestión de Docentes
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-semibold text-gray-700">Listado de Docentes</h3>
                    <a href="{{ route('admin.teachers.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-md">
                        Añadir Docente
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-6 flex items-center space-x-4">
                    <input 
                        type="text" 
                        placeholder="Buscar por nombre o email..." 
                        class="flex-grow border-gray-300 rounded-lg shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    >
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Cursos Asignados</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Puntuación Promedio</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            
                            @forelse ($teachers as $teacher)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $teacher->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $teacher->email }}</td>
                                    
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-900">
                                        <span class="font-bold text-indigo-600">{{ $teacher->courses_count ?? 0 }}</span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                        @if (isset($teacher->average_score) && $teacher->average_score !== null)
                                            <span class="font-bold text-lg {{ $teacher->average_score >= 4.0 ? 'text-green-600' : 'text-yellow-600' }}">
                                                {{ number_format($teacher->average_score, 2) }}
                                            </span> / 5.0
                                        @else
                                            <span class="text-gray-400">N/A</span>
                                        @endif
                                    </td>

                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                        @if ($teacher->status == 'active')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Activo
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Inactivo
                                            </span>
                                        @endif
                                    </td>

                                   
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2"> 
                                        
                                        
                                        <a href="{{ route('admin.teachers.edit', $teacher) }}" 
                                           title="Editar Docente" 
                                           class="inline-block p-1 rounded-md hover:bg-gray-200 transition duration-150">
                                            
                                            <img src="{{ asset('images/editar.png') }}" 
                                                 alt="Editar" 
                                                 style="height: 24px; width: 24px;" 
                                                 class="align-middle">
                                        </a>

                                        
                                        <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('¿Estás seguro de que quieres eliminar a este docente? Esto es irreversible.');" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    title="Eliminar Docente" 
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
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">
                                        <p class="mb-1">No hay docentes registrados.</p>
                                        <a href="{{ route('admin.teachers.create') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">¡Añade el primero!</a>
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