<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Leer Mensaje
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $message->subject }}</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        De: {{ $message->sender->name }} ({{ $message->sender->email }})
                        <span class="float-right">{{ $message->created_at->format('d/m/Y H:i') }}</span>
                    </p>
                </div>
                <div class="p-6">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $message->message_body }}</p>
                </div>
                <div class="p-6 bg-gray-50 border-t border-gray-200">
                    <a href="{{ route('admin.messages.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        ← Volver a la Bandeja de Entrada
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>