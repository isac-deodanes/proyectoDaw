<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    protected $fillable = [
        'user_id',
        'materia_id',
        'actividad_1',
        'actividad_2',
        'examen_1',
        'examen_2',
    ];
    public function getPromedioGlobalAttribute(): float
{
    // Obtenemos todas las planillas de notas del alumno
    $notas = $this->notas;

    // Si el alumno no tiene ninguna nota, su promedio es 0
    if ($notas->isEmpty()) {
        return 0;
    }

    // Laravel Collections tiene un método avg() que es perfecto para esto.
    // Calculamos el promedio de la columna virtual 'promedio_final' de cada una de las notas.
    $promedio = $notas->avg('promedio_final');

    return round($promedio, 2);
}
    public function getPromedioFinalAttribute(): float
    {
        $pesoActividad = 0.20; 
        $pesoEvaluacion = 0.30; 

        // Usamos el operador '?? 0' para tratar las notas nulas (no ingresadas) como un cero en el cálculo.
        $notaActividad1 = ($this->actividad_1 ?? 0) * $pesoActividad;
        $notaActividad2 = ($this->actividad_2 ?? 0) * $pesoActividad;
        $notaEvaluacion1 = ($this->examen_1 ?? 0) * $pesoEvaluacion;
        $notaEvaluacion2 = ($this->examen_2 ?? 0) * $pesoEvaluacion;

        // Sumamos todas las notas ponderadas para obtener el promedio final
        $promedio = $notaActividad1 + $notaActividad2 + $notaEvaluacion1 + $notaEvaluacion2;

        return round($promedio, 2);
    }
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function materia()
    {
        return $this->belongsTo(\App\Models\Materia::class);
    }
}

