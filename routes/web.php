<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController; 
use App\Http\Controllers\Admin\NotaController; 
use App\Http\Controllers\ReporteController;
use App\Models\Materia;

use Illuminate\Support\Facades\Route;

Route::get('/reporte/mis-notas', [ReporteController::class, 'generarReporteNotas'])
    ->middleware(['auth', 'verified', 'role:alumno'])
    ->name('reporte.notas');

Route::get('/reporte/alumnos', [ReporteController::class, 'generarReporteAlumnos'])
    ->middleware(['auth', 'verified', 'role:docente'])
    ->name('reporte.alumnos');
    
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'docente') {
        return redirect()->route('dashboard.docente');
    }

    if (auth()->user()->role === 'alumno') {
        return redirect()->route('dashboard.alumno');
    }

    // Por si acaso, si no tiene rol, lo mandamos a la raíz.
    return redirect('/');

})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard-docente', function () {
    return view('dashboard-docente'); // Carga la vista del panel de administración
})->middleware(['auth', 'verified', 'role:docente'])->name('dashboard.docente');


Route::get('/dashboard-alumno', function () {
    // Obtenemos el usuario (alumno) que ha iniciado sesión
    $alumno = Auth::user();

    // Cargamos la relación de notas para tener acceso a ellas.
    $alumno->load('notas');

    // Obtenemos la lista de todas las materias para mostrarlas.
    $materias = Materia::all();

    // Pasamos toda la información a la vista.
    return view('dashboard-alumno', [
        'alumno' => $alumno,
        'materias' => $materias
    ]);
})->middleware(['auth', 'verified', 'role:alumno'])->name('dashboard.alumno');


// --- GRUPO DE RUTAS DE ADMINISTRACIÓN (SOLO PARA DOCENTES) ---
Route::middleware(['auth', 'verified', 'role:docente'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/notas/update', [NotaController::class, 'storeOrUpdate'])->name('notas.store_or_update');
    Route::delete('/notas/{nota}', [NotaController::class, 'destroy'])->name('notas.destroy');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/update/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/delete/{user}', [UserController::class, 'destroy'])->name('users.delete');
    

});


// --- RUTAS DE PERFIL DE BREEZE ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/acerca-de', function(){
    return view('acerca-de');
})->name('acerca-de');
Route::get('/contactanos', function(){
    return view('contactanos');
})->name('contactanos');

require __DIR__.'/auth.php';