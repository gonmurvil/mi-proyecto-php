<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Empleados</title>
</head>
<body>
	<h1>listado de empleados de Gonzalo Murciano</h1>
	<p>Total de registros: {{ $employees->count() }}</p>

	@if ($employees->isEmpty())
		<p>No hay empleados que cumplan el criterio.</p>
	@else
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Edad</th>
                    <th>Fecha de contratación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>{{ $employee->emp_id }}</td>
                        <td>{{ $employee->emp_firstname }}</td>
                        <td>{{  $employee->emp_lastname }}</td>
                        <td>{{ Illuminate\Support\Carbon::parse($employee->emp_birth_date)->age }}</td>
                        <td>{{ Illuminate\Support\Carbon::parse($employee->emp_hire_date)->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
