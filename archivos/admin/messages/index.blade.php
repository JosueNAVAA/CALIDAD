<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mensajes Recibidos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-900">Bandeja de Entrada</h3>
                </div>
                @if($messages->isEmpty())
                    <div class="p-8 text-center text-gray-500">
                        No tienes mensajes nuevos.
                    </div>
                @else
                    <ul class="divide-y divide-gray-200">
                        @foreach($messages as $message)
                            <li class="p-4 hover:bg-gray-50 {{ $message->read_at ? '' : 'bg-blue-50' }}">
                                <div class="flex items-center justify-between">
                                    {{-- Contenido del mensaje a la izquierda --}}
                                    <a href="{{ route('admin.messages.show', $message) }}" class="block flex-grow mr-4">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-medium {{ $message->read_at ? 'text-gray-900' : 'text-indigo-600' }}">
                                                {{ $message->subject }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $message->created_at->format('d/m/Y H:i') }}
                                            </p>
                                        </div>
                                        <p class="text-sm text-gray-500 mt-1">De: {{ $message->sender->name }}</p>
                                    </a>
                                    
                                    {{-- *** BOTÓN DE ELIMINAR AÑADIDO *** --}}
                                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar este mensaje?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Eliminar Mensaje" class="p-1 rounded-md hover:bg-red-100 transition duration-150">
                                            <img src="{{ asset('images/eliminar.png') }}" alt="Eliminar" class="h-6 w-6" style="height: 24px; width: 24px;">
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>