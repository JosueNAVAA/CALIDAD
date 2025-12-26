<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Suscripción #{{ $subscription->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <a href="{{ route('admin.subscriptions.index') }}" class="text-indigo-600 hover:text-indigo-900 mb-6 inline-block">← Volver al Listado</a>

                    <!-- Mensajes de error/éxito -->
                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Formulario de Edición -->
                    <form method="POST" action="{{ route('admin.subscriptions.update', $subscription) }}" class="space-y-6">
                        @csrf
                        @method('PUT') {{-- NECESARIO para indicar que es una actualización (método PUT) --}}

                        <!-- Campo Usuario -->
                        <div>
                            <label for="user_id" class="block font-medium text-sm text-gray-700">Usuario (Evaluador/Estudiante)</label>
                            {{-- Se asume que $users es pasado desde el controlador --}}
                            <select id="user_id" name="user_id" required class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Seleccione un Usuario</option>
                                @foreach ($users as $user)
                                    {{-- El 'old' es importante para mantener el valor si hay un error de validación, sino usa el valor existente --}}
                                    <option value="{{ $user->id }}" {{ old('user_id', $subscription->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Campo Curso -->
                        <div>
                            <label for="course_id" class="block font-medium text-sm text-gray-700">Curso</label>
                            {{-- Se asume que $courses es pasado desde el controlador --}}
                            <select id="course_id" name="course_id" required class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Seleccione un Curso</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id', $subscription->course_id) == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }} ({{ $course->teacher->name ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Campo Fecha de Inicio -->
                        <div>
                            <label for="start_date" class="block font-medium text-sm text-gray-700">Fecha de Inicio</label>
                            {{-- Se formatea la fecha del modelo al formato Y-m-d para el input type="date" --}}
                            <input id="start_date" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="date" name="start_date" value="{{ old('start_date', optional($subscription->start_date)->format('Y-m-d')) }}" required />
                            @error('start_date')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Campo Fecha de Fin (Opcional) -->
                        <div>
                            <label for="end_date" class="block font-medium text-sm text-gray-700">Fecha de Fin (Opcional)</label>
                            {{-- Se formatea la fecha del modelo al formato Y-m-d para el input type="date". Se usa optional() por si es NULL. --}}
                            <input id="end_date" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" type="date" name="end_date" value="{{ old('end_date', optional($subscription->end_date)->format('Y-m-d')) }}" />
                            @error('end_date')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Campo Estado -->
                        <div>
                            <label for="status" class="block font-medium text-sm text-gray-700">Estado de la Suscripción</label>
                            <select id="status" name="status" required class="block w-full mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="pending" {{ old('status', $subscription->status) == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                <option value="active" {{ old('status', $subscription->status) == 'active' ? 'selected' : '' }}>Activa</option>
                                <option value="cancelled" {{ old('status', $subscription->status) == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                            @error('status')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <!-- Botón de Actualizar (Estilo Tailwind estándar) -->
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 ml-4">
                                Actualizar Suscripción
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>