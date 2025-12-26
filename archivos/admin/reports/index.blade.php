<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reportes de Evaluaciones
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Listado de Evaluaciones Recibidas</h3>
                        
                        <a href="{{ route('admin.reports.pdf') }}" 
   target="_blank" 
   class="btn btn-primary" 
   style="display: inline-flex; align-items: center; background-color: #fff6f6; border-color: #863115;">
    
    <img src="{{ asset('images/pdf.png') }}" alt="Exportar PDF" style="height: 24px; margin-right: 8px;">

    EXPORTAR A PDF
</a>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.reports.destroy') }}" onsubmit="return confirm('¿Estás seguro de que quieres eliminar los reportes seleccionados? Esta acción no se puede deshacer.');">
                        @csrf
                        @method('DELETE')

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left">
                                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Curso Evaluado</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Evaluado por</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Puntuación Promedio</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($evaluations as $evaluation)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="checkbox" name="reports_to_delete[]" value="{{ $evaluation->id }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 report-checkbox">
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                <a href="{{ route('admin.reports.show', $evaluation) }}" class="text-indigo-600 hover:text-indigo-900">
                                                    {{ $evaluation->course->name }}
                                                </a>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $evaluation->user->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @php
                                                    $averageScore = $evaluation->results->avg('score');
                                                @endphp
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    @if($averageScore >= 4.5)
                                                         bg-green-100 text-green-800
                                                    @elseif($averageScore >= 3.5)
                                                         bg-yellow-100 text-yellow-800
                                                    @else
                                                         bg-red-100 text-red-800
                                                    @endif
                                                    ">
                                                    {{ number_format($averageScore, 1) }} / 5.0
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $evaluation->created_at->format('d/m/Y') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No se han recibido evaluaciones aún.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md 
                                       font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 
                                       active:bg-red-800 focus:outline-none focus:border-red-800 focus:ring 
                                       focus:ring-red-300 disabled:opacity-25 transition">
                                Eliminar Seleccionados
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAllCheckbox = document.getElementById('selectAll');
        const individualCheckboxes = document.querySelectorAll('.report-checkbox');

        function updateSelectAllCheckbox() {
            const total = individualCheckboxes.length;
            const checked = document.querySelectorAll('.report-checkbox:checked').length;

            if (total === 0) {
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = false;
            } else if (checked === total) {
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = true;
            } else if (checked > 0) {
                selectAllCheckbox.indeterminate = true;
                selectAllCheckbox.checked = false;
            } else {
                selectAllCheckbox.indeterminate = false;
                selectAllCheckbox.checked = false;
            }
        }

        selectAllCheckbox.addEventListener('change', function() {
            individualCheckboxes.forEach(checkbox => checkbox.checked = this.checked);
            selectAllCheckbox.indeterminate = false;
        });

        individualCheckboxes.forEach(checkbox => 
            checkbox.addEventListener('change', updateSelectAllCheckbox)
        );

        updateSelectAllCheckbox();
    });
</script>

</x-app-layout>
