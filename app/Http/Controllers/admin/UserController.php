<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use App\Models\Materia;

class UserController extends Controller
{

    public function edit(\App\Models\User $user)
{
    return view('admin.users.edit', ['user' => $user]);
}

public function update(Request $request, \App\Models\User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'matricula' => 'required|string|unique:users,matricula,' . $user->id,
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string',
            'fecha_nacimiento' => 'required|date',
        ]);

        $user->update($request->all());

        return redirect()->route('admin.users.show', $user->id)->with('status', '¡Perfil del alumno actualizado exitosamente!');
    }
    public function show(User $user)
{
    // Cargamos las notas del usuario y la materia a la que pertenece cada nota
    $user->load('notas.materia');

    // Obtenemos las 4 materias fijas.
    $materias = Materia::all();

    return view('admin.users.show', [
        'alumno' => $user,
        'materias' => $materias,
    ]);
}
    public function index()
{
    // Buscamos solo los usuarios que son alumnos y los pasamos a la vista.
    $alumnos = \App\Models\User::where('role', 'alumno')->get();

    return view('admin.users.index', ['usuarios' => $alumnos]);
}
    public function create()
    {
        return view('admin.user-create');
    }

    /**
     * Almacena un nuevo docente en la base de datos.
     * Este método se activa con la ruta POST /docentes.
     */
    public function store(Request $request)
    {
        // 1. Validamos todos los campos que vienen del formulario
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.\App\Models\User::class],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
            'role' => ['required', \Illuminate\Validation\Rule::in(['alumno', 'docente'])],
            'matricula' => ['nullable', 'string', 'unique:'.\App\Models\User::class],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string'],
            'fecha_nacimiento' => ['nullable', 'date'],
        ]);

        // 2. Creamos el usuario usando los datos validados.
        // Es importante recordar hashear la contraseña.
        \App\Models\User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validatedData['password']),
            'role' => $validatedData['role'],
            'matricula' => $validatedData['matricula'],
            'telefono' => $validatedData['telefono'],
            'direccion' => $validatedData['direccion'],
            'fecha_nacimiento' => $validatedData['fecha_nacimiento'],
        ]);

        // 3. Redirigimos de vuelta al dashboard del docente con un mensaje de éxito.
        return redirect()->route('dashboard.docente')
                         ->with('status', '¡Usuario creado exitosamente con todos sus datos!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
                         ->with('status', '¡Usuario eliminado exitosamente!');
    }
}
