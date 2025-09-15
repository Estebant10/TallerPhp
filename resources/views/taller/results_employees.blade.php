    @extends('taller.index') {{-- si quieres incluir layout; en este ejemplo muestra simple --}}
{{-- Para simplicidad puedes copiar el contenido HTML minimal --}}

<!doctype html>
<html>
<head><meta charset="utf-8"><title>Resultados Empleados</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
    <h2>Resultados - Empleados</h2>

    <h4>Promedios por Departamento</h4>
    <ul>
        @foreach($averages as $dept => $avg)
            <li>{{ $dept }} : {{ number_format($avg,2) }}</li>
        @endforeach
    </ul>

    <h4>Departamento con promedio más alto: {{ $topDept }}</h4>

    <h4>Empleados por encima del promedio de su departamento</h4>
    <ul>
        @foreach($above as $e)
            <li>{{ is_object($e) ? $e->name : $e['name'] }} — {{ is_object($e) ? $e->salary : $e['salary'] }} ({{ is_object($e) ? $e->department : $e['department'] }})</li>
        @endforeach
    </ul>

    <a href="{{ url('/') }}" class="btn btn-secondary">Volver</a>
</div>
</body>
</html>
