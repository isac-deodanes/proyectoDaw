<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Calificaciones</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; line-height: 1.6; color: #333; }
        .header, .footer { text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .profile { border: 1px solid #ccc; padding: 15px; margin-bottom: 25px; border-radius: 5px; }
        .profile p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        th, td { border: 1px solid #ddd; padding: 10px; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .summary { text-align: right; margin-top: 20px; }
        .summary h2 { font-size: 22px; }
        .footer { font-size: 12px; color: #777; position: fixed; bottom: 0; width: 100%; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Resumen de Rendimiento Académico</h1>
        <p>Fecha de generación: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <div class="profile">
        <h3>Información del Alumno</h3>
        <p><strong>Nombre:</strong> {{ $alumno->name }}</p>
        <p><strong>Email:</strong> {{ $alumno->email }}</p>
        @if($alumno->matricula)
            <p><strong>Carnet:</strong> {{ $alumno->matricula }}</p>
        @endif
    </div>

    <h3>Calificaciones por Materia</h3>
    <table>
        <thead>
            <tr>
                <th>Materia</th>
                <th>Promedio Final</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($materias as $materia)
                @php
                    // Buscamos la planilla de notas para esta materia
                    $nota = $alumno->notas->where('materia_id', $materia->id)->first();
                @endphp
                <tr>
                    <td>{{ $materia->nombre }}</td>
                    <td>{{ $nota ? number_format($nota->promedio_final, 2) : 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h2>Promedio Global: {{ number_format($alumno->promedio_global, 2) }}</h2>
    </div>

    <div class="footer">
        Reporte generado por el sistema.
    </div>

</body>
</html>