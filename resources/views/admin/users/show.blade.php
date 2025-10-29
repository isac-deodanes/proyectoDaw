<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" title="Volver al listado" class="flex items-center justify-center w-10 h-10 bg-gray-200 rounded-full dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-6 h-6">
                  <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                </svg>
            </a>

            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Gestionar Notas de: {{ $alumno->name }}
            </h2>
        </div>

        <a href="{{ route('admin.users.edit', $alumno) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
            EDITAR PERFIL DEL ALUMNO
        </a>

    </div>
</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="mb-4 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-200 px-4 py-3 rounded-lg relative">
                    {{ session('status') }}
                </div>
            @endif

            @foreach ($materias as $materia)
                @php
                    $notas = $alumno->notas->where('materia_id', $materia->id)->first();
                @endphp

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ $materia->nombre }}</h3>
                        <div class="mt-2">
    @if ($notas)
        <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">
            Promedio Final:
            <span class="text-xl font-bold {{ $notas->promedio_final >= 6 ? 'text-green-500' : 'text-red-500' }}">
                {{ number_format($notas->promedio_final, 2) }}
            </span>
        </p>
    @else
        <p class="text-sm text-gray-500">Aún no hay notas para calcular un promedio.</p>
    @endif
</div>
                        <form method="POST" action="{{ route('admin.notas.store_or_update') }}" class="mt-4">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $alumno->id }}">
                            <input type="hidden" name="materia_id" value="{{ $materia->id }}">

                            <div class="grid grid-cols-1 md:grid-cols-5 gap-6 items-end">
                                <div>
                                    <x-input-label value="Actividad 1" />
                                    <x-text-input name="actividad_1" type="number" step="0.01" class="mt-1 block w-full" :value="old('actividad_1', $notas->actividad_1 ?? '')" />
                                </div>
                                <div>
                                    <x-input-label value="Actividad 2" />
                                    <x-text-input name="actividad_2" type="number" step="0.01" class="mt-1 block w-full" :value="old('actividad_2', $notas->actividad_2 ?? '')" />
                                </div>
                                <div>
                                    <x-input-label value="Evaluación 1" />
                                    <x-text-input name="examen_1" type="number" step="0.01" class="mt-1 block w-full" :value="old('examen_1', $notas->examen_1 ?? '')" />
                                </div>
                                <div>
                                    <x-input-label value="Evaluación 2" />
                                    <x-text-input name="examen_2" type="number" step="0.01" class="mt-1 block w-full" :value="old('examen_2', $notas->examen_2 ?? '')" />
                                </div>
                                <div class="flex items-center">
                                    <x-primary-button>Guardar</x-primary-button>
                                </div>
                            </div>
                        </form>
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