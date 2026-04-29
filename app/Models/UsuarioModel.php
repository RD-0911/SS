<?php

namespace App\Models;
use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';          // nombre de la tabla
    protected $primaryKey = 'Id';           // clave primaria
    protected $returnType = 'array';        // devuelve arrays asociativos
    
    // Campos que se pueden modificar desde el código
    protected $allowedFields = [
        'usuario', 
        'contrasena', 
        'Nombre', 
        'celular', 
        'Area', 
        'Correo',
        'estado',
        'ruta'
    ];
}
