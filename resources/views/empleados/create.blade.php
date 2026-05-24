<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Crear Empleado</title>
</head>
<body>
    <h2>Nuevo Empleado</h2>
    <form action="{{ route('empleados.store') }}" method="POST">
        @csrf
        @include('empleados.form')
        <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</body>
</html>