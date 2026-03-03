<h1>Lista de Disciplinas</h1>

<ul>
@foreach ($disciplinas as $disciplina)
    <li>
        <a href="/disciplinas/{{ $disciplina['id'] }}">
            {{ $disciplina['nome'] }}
        </a>
    </li>
@endforeach
</ul>
