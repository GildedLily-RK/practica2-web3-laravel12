<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>CRUD - Empleados</title>
</head>
<body>
    <div>
        <div>
            <h2>EMPLEADOS</h2>
            <a href="{{ route('empleados.create') }}" class="btn btn-primary">+ Nuevo Empleado</a>
        </div>

        <table class="table table-striped-columns">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Cargo</th>
                    <th>Salario</th>
                    <th>Fecha de Contratación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($empleados as $e)
                    <tr>
                        <td>{{ $e->id }}</td>
                        <td>{{ $e->nombre }}</td>
                        <td>{{ $e->cargo }}</td>
                        <td>{{ $e->salario }}</td>
                        <td>{{ $e->fecha_contratacion }}</td>
                        <td>
                            <a href="{{ route('empleados.edit', $e) }}" class="btn btn-warning">Editar</a>
                            <form action="{{ route('empleados.destroy', $e) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" onclick="return confirm('¿Está seguro de eliminar este empleado?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>