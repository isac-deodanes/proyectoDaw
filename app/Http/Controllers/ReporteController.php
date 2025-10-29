<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Materia;
use Mpdf\Mpdf; // <-- Importante: Importa la clase de mPDF

class ReporteController extends Controller
{
    public function generarReporteAlumnos()
{
    $alumnos = \App\Models\User::with('notas')
        ->where('role', 'alumno')
        ->get();

    $html = view('reportes.alumnos_pdf', compact('alumnos'))->render();

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P'
    ]);

    $mpdf->WriteHTML($html);
    return $mpdf->Output('reporte-de-alumnos.pdf','I');
}

    public function generarReporteNotas()
    {
        // 1. Obtener los mismos datos que en el dashboard del alumno
        $alumno = Auth::user();
        $alumno->load('notas');
        $materias = Materia::all();

        // 2. Preparar los datos para pasarlos a la vista
        $data = [
            'alumno' => $alumno,
            'materias' => $materias
        ];

        // 3. Renderizar la vista de Blade a HTML
        // El método render() convierte la vista en una cadena de texto HTML
        $html = view('reportes.notas_pdf', $data)->render();

        // 4. Crear una nueva instancia de mPDF
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P' // P para vertical, L para horizontal
        ]);

        // 5. Escribir el HTML en el PDF
        $mpdf->WriteHTML($html);

        // 6. Enviar el PDF al navegador para descarga
        // 'D' fuerza la descarga, 'I' lo muestra en el navegador.
        return $mpdf->Output('reporte-de-calificaciones.pdf', 'I');
    }
}
