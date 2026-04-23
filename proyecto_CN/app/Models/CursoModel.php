<?php

namespace App\Models;

use CodeIgniter\Model;

class CursoModel extends Model
{
    protected $table = 'curso';
    protected $primaryKey = 'curso_id';

    protected $allowedFields = [
        'nombre',
        'descripcion',
        'profesor_id',
        'imagen',
        'activo'
    ];

    protected $returnType = 'array';
}