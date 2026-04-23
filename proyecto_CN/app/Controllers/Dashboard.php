<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function misCursos()
    {
        return view('curso/mis_cursos', [
            'title' => 'Mis cursos'
        ]);
    }

    public function index()
    {
        return view('dashboard/index', [
            'title' => 'Inicio'
        ]);
    }
}