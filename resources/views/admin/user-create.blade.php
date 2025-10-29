<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard.docente') }}" title="Volver al listado" class="flex items-center justify-center w-10 h-10 bg-gray-200 rounded-full dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-6 h-6">
                  <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                </svg>
            </a>
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Lista de Alumnos
        </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Contenedor con ancho reducido y centrado --}}
            <div class="max-w-2xl mx-auto bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf
                        <div>
                            <x-input-label for="role" :value="__('Tipo de Usuario (Rol)')" class="text-gray-300" />
                            <select id="role" name="role" class="block mt-1 w-full border-gray-600 bg-gray-900 text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="alumno">Alumno</option>
                                <option value="docente">Docente</option>
                            </select>
                            <x-input-error :messages="$errors->get('role')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="name" :value="__('Nombre Completo')" class="text-gray-300"/>
                            <x-text-input id="name" class="block mt-1 w-full border-gray-600 bg-gray-900 text-gray-300" type="text" name="name" :value="old('name')" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="email" :value="__('Email')" class="text-gray-300"/>
                            <x-text-input id="email" class="block mt-1 w-full border-gray-600 bg-gray-900 text-gray-300" type="email" name="email" :value="old('email')" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="matricula" :value="__('Matrícula / ID Estudiante (Opcional)')" class="text-gray-300"/>
                            <x-text-input id="matricula" class="block mt-1 w-full border-gray-600 bg-gray-900 text-gray-300" type="text" name="matricula" :value="old('matricula')" />
                            <x-input-error :messages="$errors->get('matricula')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="telefono" :value="__('Teléfono (Opcional)')" class="text-gray-300"/>
                            <x-text-input id="telefono" class="block mt-1 w-full border-gray-600 bg-gray-900 text-gray-300" type="text" name="telefono" :value="old('telefono')" />
                            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="direccion" :value="__('Dirección (Opcional)')" class="text-gray-300"/>
                            <x-text-input id="direccion" class="block mt-1 w-full border-gray-600 bg-gray-900 text-gray-300" type="text" name="direccion" :value="old('direccion')" />
                            <x-input-error :messages="$errors->get('direccion')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="fecha_nacimiento" :value="__('Fecha de Nacimiento (Opcional)')" class="text-gray-300"/>
                            <x-text-input id="fecha_nacimiento" class="block mt-1 w-full border-gray-600 bg-gray-900 text-gray-300" type="date" name="fecha_nacimiento" :value="old('fecha_nacimiento')" />
                            <x-input-error :messages="$errors->get('fecha_nacimiento')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="password" :value="__('Contraseña')" class="text-gray-300"/>
                             <x-text-input id="password" class="block mt-1 w-full border-gray-600 bg-gray-900 text-gray-300" type="password" name="password" required />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                             <x-input-label for="password_confirmation" :value="__('Confirmar Contraseña')" class="text-gray-300"/>
                             <x-text-input id="password_confirmation" class="block mt-1 w-full border-gray-600 bg-gray-900 text-gray-300" type="password" name="password_confirmation" required />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Crear Usuario') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
