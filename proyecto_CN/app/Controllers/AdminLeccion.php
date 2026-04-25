<?php

namespace App\Controllers;

use App\Models\LeccionModel;

class AdminLeccion extends BaseController
{
    public function porCurso($curso_id)
    {
        $usuario = $this->request->usuario;

        if ($usuario['rol'] !== 'admin') {
            return $this->response->setJSON(['status' => 403]);
        }

        $model = new LeccionModel();

        $lecciones = $model
            ->where('curso_id', $curso_id)
            ->orderBy('orden', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'status' => 200,
            'lecciones' => $lecciones
        ]);
    }

    public function crear()
    {
        $usuario = $this->request->usuario;

        if ($usuario['rol'] !== 'admin') {
            return $this->response->setJSON(['status' => 403]);
        }

        $data = $this->request->getJSON(true);

        if (!$data['curso_id'] || !$data['titulo'] || !$data['url_video']) {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Datos incompletos'
            ]);
        }

        $model = new LeccionModel();

        // Obtener último orden
        $ultima = $model
            ->where('curso_id', $data['curso_id'])
            ->orderBy('orden', 'DESC')
            ->first();

        $orden = $ultima ? ($ultima['orden'] + 1) : 1;

        $model->insert([
            'curso_id' => $data['curso_id'],
            'titulo' => $data['titulo'],
            'url_video' => $data['url_video'],
            'orden' => $orden,
            'duracion_segundos' => $data['duracion_segundos'] ?? 0,
            'activo' => 1
        ]);

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Lección creada',
            'orden' => $orden
        ]);
    }

    public function eliminar($id)
    {
        $usuario = $this->request->usuario;

        if ($usuario['rol'] !== 'admin') {
            return $this->response->setJSON(['status' => 403]);
        }

        $model = new LeccionModel();

        $leccion = $model->find($id);

        if (!$leccion) {
            return $this->response->setJSON([
                'status' => 404,
                'message' => 'Lección no encontrada'
            ]);
        }

        $curso_id = $leccion['curso_id'];

        $model->delete($id);

        // Reordenar automáticamente
        $lecciones = $model
            ->where('curso_id', $curso_id)
            ->orderBy('orden', 'ASC')
            ->findAll();

        $orden = 1;
        foreach ($lecciones as $l) {
            $model->update($l['leccion_id'], ['orden' => $orden]);
            $orden++;
        }

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Lección eliminada y reordenada'
        ]);
    }

    public function upload()
    {
        $usuario = $this->request->usuario;

        if ($usuario['rol'] !== 'admin') {
            return $this->response->setJSON(['status' => 403]);
        }

        $file = $this->request->getFile('video');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Archivo inválido'
            ]);
        }

        $curso_id = $this->request->getPost('curso_id');
        $titulo = $this->request->getPost('titulo');
        $carpeta = $this->request->getPost('carpeta');
        $duracion = $this->request->getPost('duracion_segundos');

        // Crear carpeta si no existe
        $path = FCPATH . "video/" . $carpeta . "/";

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        // Nombre limpio
        $nombre = time() . '_' . $file->getClientName();

        $file->move($path, $nombre);

        $url = "video/$carpeta/$nombre";

        $model = new \App\Models\LeccionModel();

        $ultima = $model->where('curso_id', $curso_id)
            ->orderBy('orden', 'DESC')
            ->first();

        $orden = $ultima ? $ultima['orden'] + 1 : 1;

        $model->insert([
            'curso_id' => $curso_id,
            'titulo' => $titulo,
            'url_video' => $url,
            'orden' => $orden,
            'duracion_segundos' => $duracion,
            'activo' => 1
        ]);

        return $this->response->setJSON([
            'status' => 200,
            'url' => $url
        ]);
    }
}