<?php
namespace App\Controllers;

use App\Models\CursoModel;

class AdminCurso extends BaseController
{
    public function index()
    {
        $usuario = $this->request->usuario;

        if ($usuario['rol'] !== 'admin') {
            return $this->response->setJSON(['status'=>403]);
        }

        $db = \Config\Database::connect();

        $cursos = $db->table('curso c')
            ->select('c.*, p.nombre, p.apellido_paterno')
            ->join('profesor pr', 'pr.profesor_id = c.profesor_id')
            ->join('persona p', 'p.persona_id = pr.persona_id')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status' => 200,
            'cursos' => $cursos
        ]);
    }

    public function crear()
    {
        $usuario = $this->request->usuario;

        if ($usuario['rol'] !== 'admin') {
            return $this->response->setJSON(['status'=>403]);
        }

        $data = $this->request->getJSON(true);

        if (!$data['nombre'] || !$data['profesor_id']) {
            return $this->response->setJSON([
                'status' => 400,
                'message' => 'Datos incompletos'
            ]);
        }

        $model = new CursoModel();

        $model->insert([
            'nombre' => $data['nombre'],
            'descripcion' => $data['descripcion'] ?? '',
            'profesor_id' => $data['profesor_id'],
            'activo' => 1
        ]);

        return $this->response->setJSON([
            'status' => 200,
            'message' => 'Curso creado'
        ]);
    }

    public function eliminar($id)
    {
        $usuario = $this->request->usuario;

        if ($usuario['rol'] !== 'admin') {
            return $this->response->setJSON(['status'=>403]);
        }

        $model = new CursoModel();
        $model->delete($id);

        return $this->response->setJSON([
            'status' => 200
        ]);
    }
}