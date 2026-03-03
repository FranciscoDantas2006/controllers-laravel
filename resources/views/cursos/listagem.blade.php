<!DOCTYPE html>
<html>
<head>
    <title>Lista de Cursos</title>
</head>
<body>

<ul>
@foreach ($cursos as $curso)
    <li>{{ $curso }}</li>
@endforeach
</ul>

</body>
</html>
