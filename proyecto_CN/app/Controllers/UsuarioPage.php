<?php

namespace App\Controllers;

class UsuarioPage extends BaseController
{
    public function index()
    {
        return view('perfil/index', [
            'title' => 'Perfil'
        ]);
    }
}