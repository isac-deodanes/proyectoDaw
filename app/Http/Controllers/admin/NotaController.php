<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nota;

class NotaController extends Controller
{
    public function storeOrUpdate(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'materia_id' => 'required|exists:materias,id',
            'actividad_1' => 'nullable|numeric|min:0|max:10',
            'actividad_2' => 'nullable|numeric|min:0|max:10',
            'examen_1' => 'nullable|numeric|min:0|max:10',
            'examen_2' => 'nullable|numeric|min:0|max:10',
        ]);

        // 1. Busca una fila que coincida con user_id y materia_id.
        // 2. Si la encuentra, la actualiza con el resto de los datos.
        // 3. Si no la encuentra, crea una nueva fila con todos los datos.
        Nota::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'materia_id' => $validated['materia_id']
            ],
            [
                'actividad_1' => $validated['actividad_1'],
                'actividad_2' => $validated['actividad_2'],
                'examen_1' => $validated['examen_1'],
                'examen_2' => $validated['examen_2'],
            ]
        );

        return back()->with('status', '¡Notas actualizadas exitosamente!');
    }
    public function destroy(Nota $nota)
    {
        $nota->delete();
        return back()->with('status', '¡Nota eliminada exitosamente!');
    }
}
