<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgresoLeccionModel extends Model
{
    protected $table = 'progreso_leccion';
    protected $primaryKey = 'progreso_id';

    protected $allowedFields = [
        'usuario_id',
        'leccion_id',
        'segundos_vistos',
        'completado',
        'ultima_visualizacion'
    ];

    protected $returnType = 'array';

    public function getProgresoPorUsuario($usuario_id)
    {
        return $this->where('usuario_id', $usuario_id)
            ->findAll();
    }

    public function getProgresoLeccion($usuario_id, $leccion_id)
    {
        return $this->where('usuario_id', $usuario_id)
            ->where('leccion_id', $leccion_id)
            ->first();
    }
}