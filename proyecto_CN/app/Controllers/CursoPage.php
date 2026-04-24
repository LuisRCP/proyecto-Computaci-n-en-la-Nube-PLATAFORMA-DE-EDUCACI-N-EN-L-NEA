<?php

namespace App\Controllers;

class CursoPage extends BaseController
{
    public function ver($curso_id)
    {
        return view('curso/ver', [
            'curso_id' => $curso_id,
            'title' => 'Curso'
        ]);
    }

    public function misCursos()
    {
        return view('curso/mis_cursos', [
            'title' => 'Mis cursos'
        ]);
    }

    public function misCertificados()
    {
        return view('curso/mis_certificados', [
            'title' => 'Mis certificados'
        ]);
    }
}