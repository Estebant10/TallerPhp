<!doctype html>
<html>
<head><meta charset="utf-8"><title>Resultados Cálculos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
    <h2>Resultados - Cálculos</h2>

    <p>Interés compuesto (principal {{ $principal ?? 'N/A' }}): {{ number_format($compound,2) ?? 'N/A' }}</p>
    <p>{{ $kmh }} km/h = {{ number_format($ms,4) }} m/s</p>
    <p>{{ $celsius }} °C = {{ number_format($fahrenheit,2) }} °F</p>

    <h4>Salario neto</h4>
    <p>Bruto: {{ number_format($grossSalary,2) }}</p>
    <p>Net: {{ number_format($salaryNet['net'],2) }}</p>
    <p>Deducciones: {{ number_format($salaryNet['deductions'],2) }}</p>

    <a href="{{ url('/') }}" class="btn btn-secondary">Volver</a>
</div>
</body>
</html>
