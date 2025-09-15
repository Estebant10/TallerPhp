<!doctype html>
<html>
<head><meta charset="utf-8"><title>Resultados Ventas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
    <h2>Resultados - Ventas</h2>

    <p>Total ventas (registros): {{ $analysis['totalVentas'] }}</p>
    <p>Cliente que más gastó: {{ $analysis['topCustomer'] }} (Gastó: {{ number_format($analysis['topCustomerSpent'],2) }})</p>
    <p>Producto más vendido: {{ $analysis['topProduct'] }} (Cantidad: {{ $analysis['topProductQty'] }})</p>

    <a href="{{ url('/') }}" class="btn btn-secondary">Volver</a>
</div>
</body>
</html>
