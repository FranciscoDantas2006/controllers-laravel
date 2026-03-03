<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CursoController extends Controller
{
    // Exercicio 1
    public function index()
    {
        return 'Lista de cursos';
    }

    // Exercicio 2
    public function create()
    {
        return view('cursos.create');
    }

    // Exercicio 3
    public function listagem()
    {
        $cursos = ['ADS', 'Zootecnia', 'Direito'];
        return view('cursos.listagem', compact('cursos'));
    }

    // Exercicio 4
    public function show($id)
    {
        return "Curso Selecionado: ID $id";
    }

    // Exercicio 5
    public function store(Request $request)
    {
        $nomeCurso = $request->input('nome');
        return "Curso Cadastrado: $nomeCurso";
    }
}
