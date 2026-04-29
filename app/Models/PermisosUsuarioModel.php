<?php namespace App\Models;

use CodeIgniter\Model;

class PermisosUsuarioModel extends Model
{
    protected $table         = 'permisos_usuario';
    protected $allowedFields = ['usuario_id', 'modulo_id', 'permitido'];

    public function rutasPermitidasPorUsuario(int $usuarioId): array
    {
        $rows = $this->db->table('permisos_usuario pu')
            ->select('m.ruta')
            ->join('modulos m', 'm.id = pu.modulo_id')
            ->where('pu.usuario_id', $usuarioId)
            ->where('pu.permitido', 1)
            ->get()->getResultArray();

        return array_map(fn($r) => $r['ruta'], $rows);
    }
}
