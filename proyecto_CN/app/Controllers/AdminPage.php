<?php
namespace App\Controllers;

class AdminPage extends BaseController
{
    public function cursos()
    {
        return view('admin/cursos', [
            'title' => 'Admin Cursos'
        ]);
    }
}