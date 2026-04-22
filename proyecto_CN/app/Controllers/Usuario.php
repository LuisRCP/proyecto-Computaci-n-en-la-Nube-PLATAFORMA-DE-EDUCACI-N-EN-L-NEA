<?php

namespace App\Controllers;

class Usuario extends BaseController
{
    public function perfil()
    {
        $usuario = $this->request->usuario;

        unset($usuario['password']);
        unset($usuario['api_token']); 

        return $this->response->setJSON([
            'status' => 200,
            'usuario' => $usuario
        ]);
    }
}