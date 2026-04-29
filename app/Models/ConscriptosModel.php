<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\RawSql;

class ConscriptosModel extends Model
{
    protected $table      = 'conscriptos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'fecha_nacimiento',
        'lugar_nacimiento',
        'curp',
        'telefono',
        'nombre_padre',
        'nombre_madre',
        'tutor',
        'estado_civil',
        'ocupacion',
        'sabe_leer',
        'nivel_escolar',
        'grado_escolar',
        'nivel_terminado',
        'matricula',
        'bola',
        'calle',
        'calle_andador',
        'numero',
        'numero_interior',
        'colonia',
        'colonia_fracc',
        'fecha_emision',
        'fecha_alta',
        'clase'
    ];

    public function buscarPorNombreApellidos(?string $q): array
    {
        $q = trim((string) $q);
        $builder = $this->builder()->select('*');

        if ($q !== '') {
            $terms = preg_split('/\s+/', mb_strtoupper($q, 'UTF-8'));
            $terms = array_slice(array_filter($terms), 0, 5);

            $fullName = new RawSql("CONCAT_WS(' ', nombre, apellido_paterno, apellido_materno)");

            $builder->groupStart();
            foreach ($terms as $t) {
                $builder->groupStart()
                    ->like('nombre', $t, 'both')
                    ->orLike('apellido_paterno', $t, 'both')
                    ->orLike('apellido_materno', $t, 'both')
                    ->orLike($fullName, $t, 'both')
                ->groupEnd();
            }
            $builder->groupEnd();
        }

        $builder->orderBy('apellido_paterno', 'ASC')
                ->orderBy('apellido_materno', 'ASC')
                ->orderBy('nombre', 'ASC');

        return $builder->get()->getResultArray();
    }

    public function nextMatricula(string $prefix = 'D-', int $start = 826830): string
    {
        $row = $this->select('matricula')->orderBy('id', 'DESC')->first();
        $num = $start;

        if ($row && !empty($row['matricula']) && preg_match('/(\d+)/', (string)$row['matricula'], $m)) {
            $num = ((int)$m[1]) + 1;
        }

        return $prefix . str_pad((string)$num, 7, '0', STR_PAD_LEFT);
    }
}
