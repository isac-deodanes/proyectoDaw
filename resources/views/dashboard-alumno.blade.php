<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mi Panel de Alumno') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        Información del Perfil
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Estos son tus datos personales registrados en el sistema.
                    </p>
                    <div class="mt-6 space-y-4">
                        <div>
                            <strong class="text-gray-500 dark:text-gray-300">Nombre:</strong>
                            <span class="text-gray-900 dark:text-gray-100">{{ $alumno->name }}</span>
                        </div>
                        <div>
                            <strong class="text-gray-500 dark:text-gray-300">Email:</strong>
                            <span class="text-gray-900 dark:text-gray-100">{{ $alumno->email }}</span>
                        </div>
                        @if($alumno->matricula)
                        <div>
                            <strong class="text-gray-500 dark:text-gray-300">Carnet:</strong>
                            <span class="text-gray-900 dark:text-gray-100">{{ $alumno->matricula }}</span>
                        </div>
                        @endif
                        <div class="mt-6 flex items-center gap-4">
                            <a href="{{ route('reporte.notas') }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white">
                                Generar Reporte en PDF
                            </a>
                        </div>
                    </div>
            </div>
        </div>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mt-8">Mis Calificaciones</h2>

            @foreach ($materias as $materia)
                @php
                    // Buscamos la planilla de notas para esta materia específica.
                    $notas = $alumno->notas->where('materia_id', $materia->id)->first();
                @endphp

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $materia->nombre }}</h3>
                            @if ($notas)
                                <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">
                                    Promedio Final:
                                    <span class="text-xl font-bold {{ $notas->promedio_final >= 6 ? 'text-green-500' : 'text-red-500' }}">
                                        {{ number_format($notas->promedio_final, 2) }}
                                    </span>
                                </p>
                            @endif
                        </div>

                        <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Actividad 1</p>
                                <p class="text-2xl font-bold">{{ $notas->actividad_1 ?? 'N/A' }}</p>
                            </div>
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Actividad 2</p>
                                <p class="text-2xl font-bold">{{ $notas->actividad_2 ?? 'N/A' }}</p>
                            </div>
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Evaluación 1</p>
                                <p class="text-2xl font-bold">{{ $notas->examen_1 ?? 'N/A' }}</p>
                            </div>
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Evaluación 2</p>
                                <p class="text-2xl font-bold">{{ $notas->examen_2 ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @php
                $promedio = $alumno->promedio_global;
                $colorClass = '';

                if ($promedio >= 7) {
                    $colorClass = 'text-green-500'; // Aprobado
                } elseif ($promedio >= 5) {
                    $colorClass = 'text-yellow-500'; // Regular
                } else {
                    $colorClass = 'text-red-500'; // Reprobado
                }
            @endphp
                <div class="bg-gray-800 p-6 rounded-xl flex flex-row justify-evenly max-w-lg m-auto shadow-md space-y-2">
                    <div>
                        <h3 class="text-base font-semibold text-white-700" style="color:#fff">Promedio Global</h3>
                        <p class="text-base text-center font-bold {{ $colorClass }}">
                            {{ number_format($promedio, 2) }}
                        </p>
                    </div>
            </div>
        </div>
    </div>
</x-app-layout>