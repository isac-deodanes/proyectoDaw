<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Panel del Administrador
        </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" style="background-color:#2e4050">
                <div class="p-6 text-white-900" style="color:#f7f7f7">
                    {{ __("¡Has iniciado sesión como docente!") }}

                    <div class="mt-4">
                         <a href="{{ route('admin.users.create') }}" class="font-semibold text-blue-600 hover:text-blue-800">
                            Registrar Nuevo Usuario
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-8" style="background-color:#2e4050">
                <div class="p-6 text-gray-900" style="color:#f7f7f7">
                    {{ __("¡Ver listado de alumnos!") }}

                    <div class="mt-4">
                         <a href="{{ route('admin.users.index') }}" class="font-semibold text-blue-600 hover:text-blue-800">
                            Gestionar Alumnos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>