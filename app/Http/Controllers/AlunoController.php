<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AlunoController extends Controller
{
    public function index()
    {
        return 'Lista de Alunos (index)';
    }

    public function create()
    {
        return 'Formulario de cadastro de Aluno';
    }

    public function store(Request $request)
    {
        return 'Aluno salvo com sucesso (store)';
    }

    public function show(string $id)
    {
        return "Exibindo detalhes do aluno com ID: $id";
    }

    public function edit(string $id)
    {
        return "Editando aluno com ID: $id";
    }

    public function update(Request $request, string $id)
    {
        return "Aluno atualizado com ID: $id";
    }

    public function destroy(string $id)
    {
        return "Aluno removido com ID: $id";
    }
}
