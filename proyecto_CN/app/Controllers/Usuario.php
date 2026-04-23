<?php

namespace App\Controllers;

class Usuario extends BaseController
{
    public function perfil()
    {
        $usuario = $this->request->usuario;

        if (!$usuario) {
            return $this->response->setJSON([
                'status' => 401,
                'message' => 'No autenticado'
            ]);
        }

        // 🔥 Convertir ruta a URL completa
        if (!empty($usuario['imagen'])) {
            $usuario['imagen'] = base_url($usuario['imagen']);
        } else {
            $usuario['imagen'] = null;
        }

        // Seguridad
        unset($usuario['password']);
        unset($usuario['api_token']);

        return $this->response->setJSON([
            'status' => 200,
            'usuario' => $usuario
        ]);
    }

    public function actualizar()
    {
        $usuario = $this->request->usuario;

        $data = $this->request->getJSON(true);

        if (!$data || empty($data['correo'])) {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Correo requerido'
            ]);
        }

        $usuarioModel = new \App\Models\UsuarioModel();

        // Validar que no exista
        $existe = $usuarioModel
            ->where('correo', $data['correo'])
            ->where('usuario_id !=', $usuario['usuario_id'])
            ->first();

        if ($existe) {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'El correo ya está en uso'
            ]);
        }

        $usuarioModel->update($usuario['usuario_id'], [
            'correo' => $data['correo']
        ]);

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Perfil actualizado'
        ]);
    }

    public function subirAvatar()
    {
        try {

            $usuario = $this->request->usuario;

            if (!$usuario) {
                return $this->response->setJSON([
                    'status' => 401,
                    'message' => 'No autenticado'
                ]);
            }

            $file = $this->request->getFile('avatar');

            if (!$file || !$file->isValid()) {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Archivo inválido'
                ]);
            }

            // Validar extensión
            $ext = strtolower($file->getExtension());

            if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'Formato no permitido'
                ]);
            }

            // Crear carpeta si no existe
            $path = FCPATH . 'assets/avatar/';
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }

            // Nombre único
            $nombre = 'avatar_' . $usuario['usuario_id'] . '_' . time() . '.' . $ext;

            // Mover archivo
            $file->move($path, $nombre);

            // GUARDAR SOLO RUTA RELATIVA
            $rutaRelativa = 'assets/avatar/' . $nombre;

            $usuarioModel = new \App\Models\UsuarioModel();

            // (Opcional) eliminar avatar anterior
            $usuarioActual = $usuarioModel->find($usuario['usuario_id']);

            if ($usuarioActual && !empty($usuarioActual['imagen'])) {
                $oldPath = FCPATH . $usuarioActual['imagen'];
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            // Guardar en BD
            $usuarioModel->update($usuario['usuario_id'], [
                'imagen' => $rutaRelativa
            ]);

            // RESPUESTA CON URL COMPLETA (SIN duplicar base_url)
            return $this->response->setJSON([
                'status' => 200,
                'imagen' => base_url($rutaRelativa)
            ]);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => 500,
                'error' => $e->getMessage()
            ]);
        }
    }
}