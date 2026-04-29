<?php

namespace App\Controllers;

use App\Models\ConscriptosModel;
use App\Models\CallesModel;
use App\Models\ColoniasModel;
use CodeIgniter\Controller;

class Conscriptos extends Controller
{
    protected $conscriptoModel;
    protected $callesModel;
    protected $coloniasModel;

    public function __construct()
    {
        $this->conscriptoModel = new ConscriptosModel();
        $this->callesModel     = new CallesModel();
        $this->coloniasModel   = new ColoniasModel();
        helper(['form']);
    }

    // =========================================================================
    // LISTA
    // =========================================================================
    public function index()
    {
        $req     = $this->request;
        $buscar  = trim((string) $req->getGet('buscar'));
        $orden   = (string) $req->getGet('orden');
        $perPage = (int) $req->getGet('per_page') ?: 25;
        $page    = (int) $req->getGet('page') ?: 1;

        $perPage = in_array($perPage, [25,50,100,200], true) ? $perPage : 25;
        $page    = max(1, $page);

        $builder = $this->conscriptoModel->builder();

        if ($buscar !== '') {
            $b = mb_strtoupper($buscar, 'UTF-8');
            $builder->groupStart()
                ->like('UPPER(nombre)', $b)
                ->orLike('UPPER(apellido_paterno)', $b)
                ->orLike('UPPER(apellido_materno)', $b)
            ->groupEnd();
        }

        if ($orden === 'az') {
            $builder->orderBy('nombre', 'ASC')
                    ->orderBy('apellido_paterno', 'ASC')
                    ->orderBy('apellido_materno', 'ASC');
        } elseif ($orden === 'za') {
            $builder->orderBy('nombre', 'DESC')
                    ->orderBy('apellido_paterno', 'DESC')
                    ->orderBy('apellido_materno', 'DESC');
        } else {
            $builder->orderBy('id', 'DESC');
        }

        $countBuilder = clone $builder;
        $total = $countBuilder->countAllResults(false);

        $offset = max(0, ($page - 1) * $perPage);
        $builder->limit($perPage, $offset);
        $rows = $builder->get()->getResultArray();

        $data = [
            'conscriptos' => $rows,
            'buscar'      => $buscar,
            'orden'       => $orden,
            'per_page'    => $perPage,
            'page'        => $page,
            'total'       => $total,
            'calles'      => $this->callesModel->orderBy('nombre','ASC')->findAll(),
            'colonias'    => $this->coloniasModel->orderBy('nombre','ASC')->findAll(),
            'matricula'   => $this->conscriptoModel->nextMatricula(),
        ];

        return view('lista', $data);
    }

    // =========================================================================
    // OBTENER UNO (para AJAX editar)
    // =========================================================================
    public function get($id)
    {
        $row = $this->conscriptoModel->find($id);
        if (! $row) {
            return $this->response->setJSON(['success'=>false]);
        }
        return $this->response->setJSON(['success'=>true,'conscripto'=>$row]);
    }

    // =========================================================================
    // GUARDAR
    // =========================================================================
    public function guardar()
    {
        $r = $this->request;

        $fn = $r->getPost('fecha_nacimiento');
        $clase          = $fn ? (int)(new \DateTime($fn))->format('Y') : null;
        $nivelTerminado = (int) ($r->getPost('nivel_terminado') ?? 0);
        $matricula      = $this->conscriptoModel->nextMatricula();
        $upper          = fn($v) => $v !== null ? mb_strtoupper(trim($v), 'UTF-8') : null;

        $datos = [
            'nombre'           => $upper($r->getPost('nombre')),
            'apellido_paterno' => $upper($r->getPost('apellido_paterno')),
            'apellido_materno' => $upper($r->getPost('apellido_materno')),
            'fecha_nacimiento' => $fn ?: null,
            'clase'            => $clase,
            'lugar_nacimiento' => $upper($r->getPost('lugar_nacimiento')),
            'curp'             => $upper($r->getPost('curp')),
            'telefono'         => preg_replace('/\D+/', '', (string)$r->getPost('telefono')),
            'nombre_padre'     => $upper($r->getPost('nombre_padre')),
            'nombre_madre'     => $upper($r->getPost('nombre_madre')),
            'tutor'            => $upper($r->getPost('tutor')),
            'estado_civil'     => $upper($r->getPost('estado_civil')),
            'ocupacion'        => $upper($r->getPost('ocupacion')),
            'sabe_leer'        => $upper($r->getPost('sabe_leer')),
            'nivel_escolar'    => $upper($r->getPost('nivel_escolar')),
            'grado_escolar'    => $r->getPost('grado_escolar') !== '' ? (int)$r->getPost('grado_escolar') : null,
            'nivel_terminado'  => $nivelTerminado,
            'matricula'        => $matricula,
            'bola'             => $upper($r->getPost('bola')),
            'calle'            => (int)$r->getPost('calle'),
            'calle_andador'    => $upper($r->getPost('calle_andador')),
            'numero'           => $upper($r->getPost('numero')),
            'numero_interior'  => $upper($r->getPost('numero_interior')),
            'colonia'          => (int)$r->getPost('colonia'),
            'colonia_fracc'    => $upper($r->getPost('colonia_fracc')),
            'fecha_emision'    => $r->getPost('fecha_emision') ?: date('Y-m-d'),
            'fecha_alta'       => date('Y-m-d H:i:s'),
        ];

        $this->conscriptoModel->insert($datos);
        return redirect()->to(base_url('conscriptos'))->with('msg', 'Conscripto guardado correctamente');
    }

    // =========================================================================
    // ACTUALIZAR (MODIFICADO - sin parámetro en URL)
    // =========================================================================
    public function actualizar()
    {
        $r = $this->request;
        
        // Obtener el ID desde el POST en lugar de la URL
        $id = $r->getPost('id');
        
        if (!$id) {
            return redirect()->back()->with('error', 'ID no especificado');
        }

        // Verificar que el conscripto existe
        $conscripto = $this->conscriptoModel->find($id);
        if (!$conscripto) {
            return redirect()->back()->with('error', 'Conscripto no encontrado');
        }

        $upper = fn($v) => $v !== null ? mb_strtoupper(trim($v), 'UTF-8') : null;

        $datos = [
            'nombre'           => $upper($r->getPost('nombre')),
            'apellido_paterno' => $upper($r->getPost('apellido_paterno')),
            'apellido_materno' => $upper($r->getPost('apellido_materno')),
            'fecha_nacimiento' => $r->getPost('fecha_nacimiento'),
            'lugar_nacimiento' => $upper($r->getPost('lugar_nacimiento')),
            'curp'             => $upper($r->getPost('curp')),
            'telefono'         => preg_replace('/\D+/', '', (string)$r->getPost('telefono')),
            'nombre_padre'     => $upper($r->getPost('nombre_padre')),
            'nombre_madre'     => $upper($r->getPost('nombre_madre')),
            'tutor'            => $upper($r->getPost('tutor')),
            'estado_civil'     => $upper($r->getPost('estado_civil')),
            'ocupacion'        => $upper($r->getPost('ocupacion')),
            'sabe_leer'        => $upper($r->getPost('sabe_leer')),
            'nivel_escolar'    => $upper($r->getPost('nivel_escolar')),
            'grado_escolar'    => $r->getPost('grado_escolar'),
            'nivel_terminado'  => (int)($r->getPost('nivel_terminado') ?? 0),
            'bola'             => $upper($r->getPost('bola')),
            'calle'            => (int)$r->getPost('calle'),
            'calle_andador'    => $upper($r->getPost('calle_andador')),
            'numero'           => $upper($r->getPost('numero')),
            'numero_interior'  => $upper($r->getPost('numero_interior')),
            'colonia'          => (int)$r->getPost('colonia'),
            'colonia_fracc'    => $upper($r->getPost('colonia_fracc')),
            'fecha_emision'    => $r->getPost('fecha_emision'),
        ];

        // Calcular la clase si hay fecha de nacimiento
        if ($r->getPost('fecha_nacimiento')) {
            $datos['clase'] = (int)(new \DateTime($r->getPost('fecha_nacimiento')))->format('Y');
        }

        $this->conscriptoModel->update($id, $datos);
        return redirect()->to(base_url('conscriptos'))->with('msg', 'Conscripto actualizado correctamente');
    }

    // =========================================================================
    // ELIMINAR
    // =========================================================================
    public function eliminar($id)
    {
        $this->conscriptoModel->delete($id);
        return redirect()->back()->with('msg', 'Conscripto eliminado');
    }
}