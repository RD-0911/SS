<?php

namespace App\Models;

use CodeIgniter\Model;

class ColoniasModel extends Model
{
    protected $table = 'colonias';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre', 'localidad'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
}
