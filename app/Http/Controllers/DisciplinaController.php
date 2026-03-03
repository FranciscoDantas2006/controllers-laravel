<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DisciplinaController extends Controller
{
    public function index()
    {
        $disciplinas = [
            ['id' => 1, 'nome' => 'Programação Web I'],
            ['id' => 2, 'nome' => 'Programação Web II'],
            ['id' => 3, 'nome' => 'Probabilidade e Estatística']
        ];

        return view('disciplinas.index', ['disciplinas' => $disciplinas]);
    }

    public function create()
    {
        return view('disciplinas.create');
    }

    public function store(Request $request)
    {
        $nome = $request->input('nome');
        return "Disciplina '{$nome}' cadastrada com sucesso!";
    }

    public function show($id)
    {
        $nomeDisciplina = "Disciplina Genérica (ID: $id)";
        return view('disciplinas.show', [
            'id' => $id,
            'nome' => $nomeDisciplina
        ]);
    }
}
