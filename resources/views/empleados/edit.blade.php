<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Editar Empleado</title>
</head>
<body>
    <h2>Editar la Información del Empleado</h2>
    <form action="{{ route('empleados.update', $empleado) }}" method="POST">
        @csrf @method('PUT')
        @include('empleados.form')
        <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</body>
</html>