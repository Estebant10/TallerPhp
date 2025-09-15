<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Taller PHP Avanzado - Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h1 class="mb-4">Taller PHP Avanzado - Example App</h1>

    {{-- Formulario Empleados --}}
    <div class="card mb-3">
        <div class="card-header">1. Empleados (promedios por departamento)</div>
        <div class="card-body">
            <form action="{{ route('employees.process') }}" method="POST">
                @csrf
                <div id="employees-list">
                    <div class="row mb-2 employee-row">
                        <div class="col"><input name="name[]" class="form-control" placeholder="Nombre" value="Juan"></div>
                        <div class="col"><input name="salary[]" type="number" step="0.01" class="form-control" placeholder="Salario" value="2500000"></div>
                        <div class="col"><input name="department[]" class="form-control" placeholder="Departamento" value="TI"></div>
                    </div>
                </div>
                <button type="button" id="add-employee" class="btn btn-sm btn-outline-secondary mb-2">Añadir empleado</button>
                <button class="btn btn-primary">Procesar empleados</button>
            </form>
        </div>
    </div>

    {{-- Formulario Ventas --}}
    <div class="card mb-3">
        <div class="card-header">2. Ventas (JSON o campos)</div>
        <div class="card-body">
            <form action="{{ route('sales.process') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label>Ingresar JSON de ventas (opcional)</label>
                    <textarea name="ventas_json" rows="4" class="form-control" placeholder='Ejemplo: [{"id":1,"cliente":"Ana","producto":"Lap","cantidad":2,"precio":1500,"fecha":"2025-09-01"}]'></textarea>
                </div>
                <div class="mb-2">
                    <button class="btn btn-primary">Procesar ventas</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Formulario Cálculos --}}
    <div class="card mb-3">
        <div class="card-header">3. Cálculos matemáticos</div>
        <div class="card-body">
            <form action="{{ route('calculations.process') }}" method="POST">
                @csrf
                <h6>Interés compuesto</h6>
                <div class="row mb-2">
                    <div class="col"><input name="principal" class="form-control" placeholder="Principal (ej. 1000)"></div>
                    <div class="col"><input name="rate" class="form-control" placeholder="Tasa (ej. 0.05)"></div>
                    <div class="col"><input name="periods" class="form-control" placeholder="Periodos (ej. 2)"></div>
                </div>

                <h6>Conversión velocidad</h6>
                <div class="row mb-2">
                    <div class="col"><input name="kmh" class="form-control" placeholder="Km/h"></div>
                </div>

                <h6>Conversión temperatura</h6>
                <div class="row mb-2">
                    <div class="col"><input name="celsius" class="form-control" placeholder="Celsius"></div>
                </div>

                <h6>Salario neto Colombia</h6>
                <div class="row mb-2">
                    <div class="col"><input name="gross" class="form-control" placeholder="Salario bruto"></div>
                </div>

                <button class="btn btn-success">Calcular</button>
            </form>
        </div>
    </div>

    {{-- Upload image --}}
    <div class="card mb-3">
        <div class="card-header">4. Subir imagen (Intervention)</div>
        <div class="card-body">
            <form action="{{ route('image.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="image" class="form-control mb-2">
                <button class="btn btn-secondary">Subir y redimensionar</button>
            </form>
            @if(session('image_path'))
                <div class="mt-2">
                    <p>Imagen guardada: <a href="{{ asset(session('image_path')) }}" target="_blank">{{ asset(session('image_path')) }}</a></p>
                    <img src="{{ asset(session('image_path')) }}" style="max-width:300px;">
                </div>
            @endif
        </div>
    </div>

    {{-- PDF / Mail --}}
    <div class="card mb-3">
        <div class="card-header">5. Generar PDF y Enviar correo</div>
        <div class="card-body">
            <form action="{{ route('pdf.generate') }}" method="POST" class="mb-2">
                @csrf
                <textarea name="html" class="form-control mb-2" rows="3"><h1>Reporte</h1><p>Contenido de ejemplo</p></textarea>
                <button class="btn btn-outline-primary">Generar PDF (abrir)</button>
            </form>

            <form action="{{ route('mail.send') }}" method="POST">
                @csrf
                <input name="to" class="form-control mb-2" placeholder="destinatario@example.com">
                <input name="subject" class="form-control mb-2" placeholder="Asunto">
                <textarea name="body" class="form-control mb-2">Cuerpo</textarea>
                <button class="btn btn-outline-success">Enviar correo (intento)</button>
            </form>
        </div>
    </div>

</div>

<script>
document.getElementById('add-employee').addEventListener('click', function(){
    const template = document.querySelector('.employee-row').cloneNode(true);
    template.querySelectorAll('input').forEach(i => i.value = '');
    document.getElementById('employees-list').appendChild(template);
});
</script>
</body>
</html>