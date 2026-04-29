<?php

namespace App\Controllers;

use App\Models\LocalidadesModel;
use App\Models\ColoniasModel;
use App\Models\CallesModel;

class Catalogo extends BaseController
{
    protected $localidadesModel;
    protected $coloniasModel;
    protected $callesModel;

    public function __construct()
    {
        $this->localidadesModel = new LocalidadesModel();
        $this->coloniasModel    = new ColoniasModel();
        $this->callesModel      = new CallesModel();
        helper('security'); // Para funciones CSRF
    }

    // Vista principal del catálogo
    public function index()
    {
        $session = session();
        if (!$session->has('usuario')) {
            return redirect()->to(base_url('auth'));
        }

        $data = [
            'localidades' => $this->localidadesModel->findAll(),
            'colonias'    => $this->coloniasModel->findAll(),
            'calles'      => $this->callesModel->findAll()
        ];

        return view('catalogo', $data);
    }

    // ---------- JSON FILTROS ----------
    public function getColonias($localidadId)
    {
        return $this->response->setJSON(
            $this->coloniasModel->where('localidad', $localidadId)->findAll()
        );
    }

    public function getCalles($localidadId)
    {
        return $this->response->setJSON(
            $this->callesModel->where('localidad', $localidadId)->findAll()
        );
    }

    // ========== CRUD AJAX ==========
    private function jsonOk($extra = [])
    {
        return $this->response->setJSON(array_merge(
            ['status' => 'ok', 'token' => csrf_hash()],
            $extra
        ));
    }

    private function jsonError($msg, $code = 400)
    {
        return $this->response
            ->setStatusCode($code)
            ->setJSON(['status' => 'error', 'message' => $msg, 'token' => csrf_hash()]);
    }

    public function agregar($tipo)
    {
        $nombre    = trim((string) $this->request->getPost('nombre'));
        $localidad = $this->request->getPost('localidad'); // solo aplica para colonia/calles

        if ($nombre === '') {
            return $this->jsonError('El nombre es requerido');
        }

        switch ($tipo) {
            case 'localidad':
                $this->localidadesModel->insert(['nombre' => $nombre]);
                break;

            case 'colonia':
                if (empty($localidad)) return $this->jsonError('Seleccione una localidad');
                $this->coloniasModel->insert([
                    'nombre' => $nombre,
                    'localidad' => (int)$localidad
                ]);
                break;

            case 'calles':
                if (empty($localidad)) return $this->jsonError('Seleccione una localidad');
                $this->callesModel->insert([
                    'nombre' => $nombre,
                    'localidad' => (int)$localidad,
                    'municipio' => 10 // siempre 10
                ]);
                break;

            default:
                return $this->jsonError('Tipo inválido');
        }

        return $this->jsonOk();
    }

    public function editar($tipo, $id)
    {
        $nombre    = trim((string) $this->request->getPost('nombre'));
        $localidad = $this->request->getPost('localidad');

        if ($nombre === '') {
            return $this->jsonError('El nombre es requerido');
        }

        switch ($tipo) {
            case 'localidad':
                $this->localidadesModel->update($id, ['nombre' => $nombre]);
                break;

            case 'colonia':
                if (empty($localidad)) return $this->jsonError('Seleccione una localidad');
                $this->coloniasModel->update($id, [
                    'nombre' => $nombre,
                    'localidad' => (int)$localidad
                ]);
                break;

            case 'calles':
                if (empty($localidad)) return $this->jsonError('Seleccione una localidad');
                $this->callesModel->update($id, [
                    'nombre' => $nombre,
                    'localidad' => (int)$localidad,
                    'municipio' => 10
                ]);
                break;

            default:
                return $this->jsonError('Tipo inválido');
        }

        return $this->jsonOk();
    }

    public function eliminar($tipo, $id)
    {
        switch ($tipo) {
            case 'localidad':
                $this->localidadesModel->delete($id);
                break;

            case 'colonia':
                $this->coloniasModel->delete($id);
                break;

            case 'calles':
                $this->callesModel->delete($id);
                break;

            default:
                return $this->jsonError('Tipo inválido');
        }

        return $this->jsonOk();
    }
}
