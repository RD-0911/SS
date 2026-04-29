<?php

namespace App\Models;

use CodeIgniter\Model;

class LocalidadesModel extends Model
{
    protected $table = 'localidades';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
}
