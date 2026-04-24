<?php

namespace App\Controllers;

use App\Models\CursoModel;

class Curso extends BaseController
{
    public function index()
    {
        $usuario = $this->request->usuario;

        $usuario_id = $usuario['usuario_id'];

        $db = \Config\Database::connect();

        $cursos = $db->table('curso c')
            ->select('c.*, COALESCE(i.progreso, 0) as progreso')
            ->join('inscripcion i', 'i.curso_id = c.curso_id AND i.usuario_id = '.$usuario_id, 'left')
            ->where('c.activo', 1)
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status' => 200,
            'cursos' => $cursos
        ]);
    }

    public function ver($id)
    {
        $cursoModel = new CursoModel();

        $curso = $cursoModel->find($id);

        if (!$curso) {
            return $this->response->setJSON([
                'status' => 404,
                'message' => 'Curso no encontrado'
            ]);
        }

        return $this->response->setJSON([
            'status' => 200,
            'curso' => $curso
        ]);
    }

        public function generarCertificado($curso_id)
        {
            try {

                $usuario = $this->request->usuario;

                if (!$usuario) {
                    return $this->response->setJSON([
                        'status' => 401,
                        'message' => 'Usuario no autenticado'
                    ]);
                }

                $usuario_id = $usuario['usuario_id'];

                $db = \Config\Database::connect();

                // 1. Validar que esté al 100%
                $ins = $db->table('inscripcion')
                    ->where('usuario_id', $usuario_id)
                    ->where('curso_id', $curso_id)
                    ->get()
                    ->getRow();

                if (!$ins || $ins->progreso < 100) {
                    return $this->response->setJSON([
                        'status' => 403,
                        'message' => 'Debes completar el curso'
                    ]);
                }

                // 2. Datos usuario
                $persona = $db->table('usuario u')
                    ->select('p.nombre, p.apellido_paterno, p.apellido_materno')
                    ->join('persona p', 'p.persona_id = u.persona_id')
                    ->where('u.usuario_id', $usuario_id)
                    ->get()
                    ->getRow();

                $nombre = trim($persona->nombre . ' ' . $persona->apellido_paterno . ' ' . $persona->apellido_materno);

                // 3. Datos curso
                $curso = $db->table('curso')
                    ->where('curso_id', $curso_id)
                    ->get()
                    ->getRow();

                // 4. Crear PDF bonito
                $pdf = new \FPDF('L', 'mm', 'A4'); // Horizontal
                $pdf->AddPage();

                // Fondo blanco
                $pdf->SetFillColor(255, 255, 255);
                $pdf->Rect(0, 0, 297, 210, 'F');

                // Marco
                $pdf->SetDrawColor(0, 102, 204);
                $pdf->SetLineWidth(2);
                $pdf->Rect(10, 10, 277, 190);

                // Línea decorativa
                $pdf->SetDrawColor(0, 180, 120);
                $pdf->SetLineWidth(1);
                $pdf->Line(20, 40, 277, 40);

                // Título
                $pdf->SetFont('Arial', 'B', 28);
                $pdf->SetTextColor(0, 0, 0);
                $pdf->Cell(0, 40, utf8_decode('CERTIFICADO'), 0, 1, 'C');

                // Subtítulo
                $pdf->SetFont('Arial', '', 14);
                $pdf->SetTextColor(80, 80, 80);
                $pdf->Cell(0, 10, utf8_decode('Otorgado a'), 0, 1, 'C');

                // Nombre
                $pdf->SetFont('Arial', 'B', 24);
                $pdf->SetTextColor(0, 102, 204);
                $pdf->Cell(0, 15, utf8_decode($nombre), 0, 1, 'C');

                // Texto
                $pdf->SetFont('Arial', '', 14);
                $pdf->SetTextColor(50, 50, 50);
                $pdf->Cell(0, 10, utf8_decode('Por haber completado satisfactoriamente el curso'), 0, 1, 'C');

                // Curso
                $pdf->SetFont('Arial', 'B', 20);
                $pdf->SetTextColor(0, 0, 0);
                $pdf->Cell(0, 12, utf8_decode($curso->nombre), 0, 1, 'C');

                // Fecha
                $pdf->Ln(10);
                $pdf->SetFont('Arial', '', 12);
                $fecha = date('d/m/Y');
                $pdf->Cell(0, 10, utf8_decode("Fecha de emisión: $fecha"), 0, 1, 'C');

                // Firma simulada
                $pdf->Ln(15);
                $pdf->Cell(0, 10, '______________________________', 0, 1, 'C');
                $pdf->Cell(0, 5, utf8_decode('Firma del instructor'), 0, 1, 'C');

                // 5. Guardar archivo
                $filename = "certificado_{$usuario_id}_{$curso_id}.pdf";
                $path = FCPATH . "assets/pdf/" . $filename;

                // crear carpeta si no existe
                if (!is_dir(FCPATH . "assets/pdf")) {
                    mkdir(FCPATH . "assets/pdf", 0777, true);
                }

                $pdf->Output('F', $path);

                $url = base_url("assets/pdf/" . $filename);

                // 6. Guardar en BD (opcional)
                $db->table('certificado')->replace([
                    'usuario_id' => $usuario_id,
                    'curso_id' => $curso_id,
                    'url_archivo' => $url
                ]);

                return $this->response->setJSON([
                    'status' => 200,
                    'url' => $url
                ]);

            } catch (\Throwable $e) {

                return $this->response->setJSON([
                    'status' => 500,
                    'error' => $e->getMessage()
                ]);
            }
        }

    public function calificar($curso_id)
    {
        try {

            $usuario = $this->request->usuario;

            if (!$usuario) {
                return $this->response->setJSON([
                    'status' => 401,
                    'message' => 'Usuario no autenticado'
                ]);
            }

            $usuario_id = $usuario['usuario_id'];

            // Leer JSON (fetch envía JSON, no form-data)
            $input = $this->request->getJSON(true);

            $estrellas = isset($input['estrellas']) ? (int)$input['estrellas'] : 0;
            $comentario = isset($input['comentario']) ? trim($input['comentario']) : '';

            // Validación básica
            if ($estrellas < 1 || $estrellas > 5) {
                return $this->response->setJSON([
                    'status' => 400,
                    'message' => 'La calificación debe ser entre 1 y 5 estrellas'
                ]);
            }

            $db = \Config\Database::connect();

            // Validar que el curso esté COMPLETADO
            $inscripcion = $db->table('inscripcion')
                ->where('usuario_id', $usuario_id)
                ->where('curso_id', $curso_id)
                ->get()
                ->getRow();

            if (!$inscripcion || (float)$inscripcion->progreso < 100) {
                return $this->response->setJSON([
                    'status' => 403,
                    'message' => 'Debes completar el curso para poder calificarlo'
                ]);
            }

            // Verificar si ya calificó
            $calificacionExistente = $db->table('calificacion')
                ->where('usuario_id', $usuario_id)
                ->where('curso_id', $curso_id)
                ->get()
                ->getRow();

            if ($calificacionExistente) {

                // UPDATE
                $db->table('calificacion')
                    ->where('calificacion_id', $calificacionExistente->calificacion_id)
                    ->update([
                        'estrellas' => $estrellas,
                        'comentario' => $comentario
                    ]);

            } else {

                // INSERT
                $db->table('calificacion')->insert([
                    'usuario_id' => $usuario_id,
                    'curso_id' => $curso_id,
                    'estrellas' => $estrellas,
                    'comentario' => $comentario
                ]);
            }

            return $this->response->setJSON([
                'status' => 200,
                'message' => 'Calificación guardada correctamente'
            ]);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => 500,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function misCursos()
    {
        $usuario = $this->request->usuario;

        if (!$usuario) {
            return $this->response->setJSON([
                'status' => 401,
                'message' => 'No autenticado'
            ]);
        }

        $db = \Config\Database::connect();

        $cursos = $db->table('inscripcion i')
            ->select('
                c.curso_id,
                c.nombre,
                c.descripcion,
                c.imagen,
                i.progreso
            ')
            ->join('curso c', 'c.curso_id = i.curso_id')
            ->where('i.usuario_id', $usuario['usuario_id'])
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status' => 200,
            'cursos' => $cursos
        ]);
    }

    public function misCertificados()
    {
        $usuario = $this->request->usuario;

        if (!$usuario) {
            return $this->response->setJSON([
                'status' => 401,
                'message' => 'No autenticado'
            ]);
        }

        $db = \Config\Database::connect();

        $certificados = $db->table('certificado c')
            ->select('c.*, curso.nombre')
            ->join('curso', 'curso.curso_id = c.curso_id')
            ->where('c.usuario_id', $usuario['usuario_id'])
            ->orderBy('c.fecha_generacion', 'DESC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status' => 200,
            'certificados' => $certificados
        ]);
    }
}