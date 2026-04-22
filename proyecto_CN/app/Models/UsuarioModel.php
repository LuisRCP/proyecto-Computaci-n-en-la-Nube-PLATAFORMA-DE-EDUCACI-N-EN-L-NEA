<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'usuario_id';

    protected $allowedFields = [
        'persona_id',
        'correo',
        'password',
        'imagen',
        'tema',
        'rol',
        'activo',
        'api_token'
    ];

    protected $returnType = 'array';
    protected $useTimestamps = false;

    public function getByCorreo($correo)
    {
        return $this->where('correo', $correo)->first();
    }
}