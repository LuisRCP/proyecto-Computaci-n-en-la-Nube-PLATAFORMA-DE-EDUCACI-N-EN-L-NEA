<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\UsuarioModel;

class AuthTokenFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');

        if (!$header) {
            return service('response')->setJSON([
                'status' => 401,
                'message' => 'Token requerido'
            ]);
        }

        // Espera formato: Bearer TOKEN
        if (!preg_match('/Bearer\s(\S+)/', $header, $matches)) {
            return service('response')->setJSON([
                'status' => 401,
                'message' => 'Token inválido'
            ]);
        }

        $token = $matches[1];

        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->where('api_token', $token)->first();

        if (!$usuario) {
            return service('response')->setJSON([
                'status' => 401,
                'message' => 'Token no válido'
            ]);
        }

        // Guardar usuario en request (útil después)
        $request->usuario = $usuario;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}