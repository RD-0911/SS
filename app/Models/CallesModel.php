<?php

namespace App\Models;

use CodeIgniter\Model;

class CallesModel extends Model
{
    protected $table = 'calles';
    protected $primaryKey = 'id';
   protected $allowedFields = ['municipio', 'localidad', 'nombre'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
}
