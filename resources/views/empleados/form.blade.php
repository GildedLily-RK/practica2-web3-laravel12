<label for="">Nombre</label>
<input type="text" name="nombre" value="{{old('nombre', $empleado->nombre ?? '')}}"> <br>

<label for="">Cargo</label>
<input type="text" name="cargo" value="{{old('cargo', $empleado->cargo ?? '')}}"> <br>

<label for="">Salario</label>
<input type="number" name="salario" value="{{old('salario', $empleado->salario ?? '')}}"> <br>

<label for="">Fecha de Contratación</label>
<input type="date" name="fecha_contratacion" value="{{old('fecha_contratacion', $empleado->fecha_contratacion ?? '')}}"> <br>