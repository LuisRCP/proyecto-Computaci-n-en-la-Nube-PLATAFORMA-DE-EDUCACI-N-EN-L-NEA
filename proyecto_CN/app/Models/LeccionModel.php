<?php

namespace App\Models;

use CodeIgniter\Model;

class LeccionModel extends Model
{
    protected $table = 'leccion';
    protected $primaryKey = 'leccion_id';

    protected $allowedFields = [
        'curso_id',
        'titulo',
        'url_video',
        'orden',
        'duracion_segundos',
        'activo'
    ];

    protected $returnType = 'array';

    public function getLeccionesPorCurso($curso_id)
    {
        return $this->where('curso_id', $curso_id)
            ->where('activo', 1)
            ->orderBy('orden', 'ASC')
            ->findAll();
    }
}