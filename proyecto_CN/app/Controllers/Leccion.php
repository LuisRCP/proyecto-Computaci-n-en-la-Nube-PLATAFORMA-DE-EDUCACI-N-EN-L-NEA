<?php

namespace App\Controllers;

use App\Models\LeccionModel;
use App\Models\ProgresoLeccionModel;

class Leccion extends BaseController
{
    public function porCurso($curso_id)
    {
        $usuario = $this->request->usuario;

        $leccionModel = new LeccionModel();
        $progresoModel = new ProgresoLeccionModel();

        // 1. Obtener lecciones ordenadas
        $lecciones = $leccionModel->getLeccionesPorCurso($curso_id);

        // 2. Obtener progreso del usuario
        $progreso = $progresoModel->getProgresoPorUsuario($usuario['usuario_id']);

        // 3. Crear mapa de lecciones completadas
        $completadasMap = [];
        foreach ($progreso as $p) {
            if ($p['completado'] == 1) {
                $completadasMap[$p['leccion_id']] = true;
            }
        }

        // 4. Evaluar desbloqueo correctamente (por ORDEN)
        $resultado = [];

        foreach ($lecciones as $index => $l) {

            if ($l['orden'] == 1) {
                $desbloqueada = true;
            } else {
                $leccionAnterior = $lecciones[$index - 1];

                $desbloqueada = isset(
                    $completadasMap[$leccionAnterior['leccion_id']]
                );
            }

            $resultado[] = [
                'id' => $l['leccion_id'],
                'titulo' => $l['titulo'],
                'url_video' => $l['url_video'],
                'orden' => $l['orden'],
                'desbloqueada' => $desbloqueada,
                'completada' => isset($completadasMap[$l['leccion_id']])
            ];
        }

        return $this->response->setJSON([
            'status' => 200,
            'lecciones' => $resultado
        ]);
    }

    public function completar($leccion_id)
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

            $progresoModel = new \App\Models\ProgresoLeccionModel();
            $leccionModel  = new \App\Models\LeccionModel();

            // 1. Obtener la lección
            $leccion = $leccionModel->find($leccion_id);

            if (!$leccion) {
                return $this->response->setJSON([
                    'status' => 404,
                    'message' => 'Lección no encontrada'
                ]);
            }

            $curso_id = $leccion['curso_id'];

            // 2. Guardar progreso (insert/update)
            $progreso = $progresoModel
                ->where('usuario_id', $usuario_id)
                ->where('leccion_id', $leccion_id)
                ->first();

            if ($progreso) {
                $progresoModel->update($progreso['progreso_id'], [
                    'completado' => 1,
                    'ultima_visualizacion' => date('Y-m-d H:i:s')
                ]);
            } else {
                $progresoModel->insert([
                    'usuario_id' => $usuario_id,
                    'leccion_id' => $leccion_id,
                    'segundos_vistos' => 0,
                    'completado' => 1,
                    'ultima_visualizacion' => date('Y-m-d H:i:s')
                ]);
            }

            $db = \Config\Database::connect();

            // 3. ASEGURAR INSCRIPCIÓN (CLAVE DEL BUG)
            $inscripcion = $db->table('inscripcion')
                ->where('usuario_id', $usuario_id)
                ->where('curso_id', $curso_id)
                ->get()
                ->getRow();

            if (!$inscripcion) {
                $db->table('inscripcion')->insert([
                    'usuario_id' => $usuario_id,
                    'curso_id' => $curso_id,
                    'progreso' => 0
                ]);
            }

            // 4. Calcular progreso REAL del curso

            // total de lecciones del curso
            $totalLecciones = $leccionModel
                ->where('curso_id', $curso_id)
                ->where('activo', 1)
                ->countAllResults();

            // completadas SOLO de este curso
            $completadas = $db->table('progreso_leccion pl')
                ->select('COUNT(*) as total')
                ->join('leccion l', 'l.leccion_id = pl.leccion_id')
                ->where('pl.usuario_id', $usuario_id)
                ->where('pl.completado', 1)
                ->where('l.curso_id', $curso_id)
                ->get()
                ->getRow()
                ->total;

            $porcentaje = $totalLecciones > 0
                ? round(($completadas / $totalLecciones) * 100, 2)
                : 0;

            // 5. Actualizar inscripción con progreso
            $db->table('inscripcion')
                ->where('usuario_id', $usuario_id)
                ->where('curso_id', $curso_id)
                ->update([
                    'progreso' => $porcentaje
                ]);

            return $this->response->setJSON([
                'status' => 200,
                'message' => 'Lección completada',
                'progreso' => $porcentaje
            ]);

        } catch (\Throwable $e) {

            return $this->response->setJSON([
                'status' => 500,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function marcarComoCompletada($usuario_id, $leccion_id)
    {
        $existe = $this->getProgresoLeccion($usuario_id, $leccion_id);

        if ($existe) {
            return $this->update($existe['progreso_id'], [
                'completado' => 1
            ]);
        }

        return $this->insert([
            'usuario_id' => $usuario_id,
            'leccion_id' => $leccion_id,
            'completado' => 1
        ]);
    }
}