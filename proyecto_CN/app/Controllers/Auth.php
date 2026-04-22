<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\PersonaModel;

class Auth extends BaseController
{
    public function login()
    {
        $usuarioModel = new UsuarioModel();

        $data = $this->request->getJSON(true);

        $correo = $data['correo'] ?? null;
        $password = $data['password'] ?? null;

        if (!$correo || !$password) {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Datos incompletos'
            ]);
        }

        $usuario = $usuarioModel->getByCorreo($correo);

        if (!$usuario) {
            return $this->response->setJSON([
                'status' => 401,
                'message' => 'Usuario no encontrado'
            ]);
        }

        if (!password_verify($password, $usuario['password'])) {
            return $this->response->setJSON([
                'status' => 401,
                'message' => 'Contraseña incorrecta'
            ]);
        }

        // Generar token
        $token = bin2hex(random_bytes(32));

        $usuarioModel->update($usuario['usuario_id'], [
            'api_token' => $token
        ]);

        // ❗ ocultar password
        unset($usuario['password']);

        return $this->response->setJSON([
            'status' => 200,
            'token' => $token,
            'usuario' => $usuario
        ]);
    }

    public function register()
    {
        $db = \Config\Database::connect();
        $usuarioModel = new UsuarioModel();
        $personaModel = new PersonaModel();

        $data = $this->request->getJSON(true);

        $nombre = $data['nombre'] ?? null;
        $ap_paterno = $data['apellido_paterno'] ?? null;
        $ap_materno = $data['apellido_materno'] ?? null;
        $correo = $data['correo'] ?? null;
        $password = $data['password'] ?? null;

        // Validaciones
        if (!$nombre || !$ap_paterno || !$correo || !$password) {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Datos incompletos'
            ]);
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Correo inválido'
            ]);
        }

        if (strlen($password) < 6) {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'La contraseña debe tener al menos 6 caracteres'
            ]);
        }

        // Verificar duplicado
        if ($usuarioModel->where('correo', $correo)->first()) {
            return $this->response->setJSON([
                'status' => 409,
                'message' => 'El correo ya está registrado'
            ]);
        }

        $db->transStart();

        // Crear persona
        $persona_id = $personaModel->insert([
            'nombre' => $nombre,
            'apellido_paterno' => $ap_paterno,
            'apellido_materno' => $ap_materno
        ]);

        // Crear usuario
        $usuario_id = $usuarioModel->insert([
            'persona_id' => $persona_id,
            'correo' => $correo,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'rol' => 'alumno',
            'activo' => 1
        ]);

        // Generar token automático
        $token = bin2hex(random_bytes(32));

        $usuarioModel->update($usuario_id, [
            'api_token' => $token
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON([
                'status' => 500,
                'message' => 'Error al registrar usuario'
            ]);
        }

        return $this->response->setJSON([
            'status' => 201,
            'message' => 'Usuario registrado correctamente',
            'token' => $token
        ]);
    }
}