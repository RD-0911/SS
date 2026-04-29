<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class PanelController extends BaseController
{
    private function noCache()
    {
        $response = service('response');
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->setHeader('Cache-Control', 'post-check=0, pre-check=0', false);
        $response->setHeader('Pragma', 'no-cache');
        $response->setHeader('Expires', '0');
    }

    // --------------------------
    // PANEL ADMIN (tipo = 1)
    // --------------------------
    public function index()
    {
        if (!session()->get('usuario')) {
            return redirect()->to(base_url('/auth'));
        }
        if (session('usuario.tipo') != 1) {
            return redirect()->to(base_url('/panel2'));
        }
        $this->noCache();
        return view('panel');
    }

    // --------------------------
    // PANEL USUARIO (tipo = 2)
    // --------------------------
    public function usuario()
    {
        if (!session()->get('usuario')) {
            return redirect()->to(base_url('/auth'));
        }
        if (session('usuario.tipo') != 2) {
            return redirect()->to(base_url('/panel'));
        }
        $this->noCache();
        return view('panel2');
    }

    // --------------------------
    // OTRAS VISTAS (solo admin)
    // --------------------------
    public function usuarios()
    {
        if (!session()->get('usuario') || session('usuario.tipo') != 1) {
            return redirect()->to(base_url('/auth'));
        }
        $this->noCache();
        return view('usuarios');
    }

    public function catalogo()
    {
        if (!session()->get('usuario') || session('usuario.tipo') != 1) {
            return redirect()->to(base_url('/auth'));
        }
        $this->noCache();
        return view('catalogo');
    }

    public function registro()
    {
        if (!session()->get('usuario')) {
            return redirect()->to(base_url('/auth'));
        }
        $this->noCache();
        return view('registro');
    }

    // --------------------------
    // PERFIL (foto y estado)
    // --------------------------
    public function updateProfile()
    {
        // Asegura POST (evita falso negativo por mayúsculas/minúsculas)
        if (!$this->request->is('post')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Método no permitido',
                csrf_token() => csrf_hash(),
            ])->setStatusCode(405);
        }

        // Verifica sesión
        $usuario = session('usuario');
        if (!$usuario || empty($usuario['id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesión expirada o usuario no autenticado',
                csrf_token() => csrf_hash(),
            ])->setStatusCode(401);
        }

        $userId = (int) $usuario['id'];
        $data   = [];

        // ----- Estado -----
        $status = $this->request->getPost('status');
        if ($status) {
            $valid = ['online','offline','busy','away'];
            if (in_array($status, $valid, true)) {
                $data['estado'] = $status;
                session()->set('usuario.estado', $status);
            }
        }

        // ----- Foto -----
        $photo = $this->request->getFile('foto_perfil');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            $ext = strtolower($photo->getClientExtension());
            if (in_array($ext, ['jpg','jpeg','png','gif'], true)) {

                // Asegura carpeta
                $targetDir = ROOTPATH . 'public/img/perfiles';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0775, true);
                }

                $newName = $photo->getRandomName();
                $photo->move($targetDir, $newName);

                // Guarda SOLO ruta relativa
                $data['ruta'] = 'img/perfiles/' . $newName;
                session()->set('usuario.ruta', $data['ruta']);

                // Borra foto anterior (ruta relativa en BD)
                $userModel = new UsuarioModel();
                $oldPhoto  = $userModel->find($userId)['ruta'] ?? '';
                if ($oldPhoto) {
                    $fullPath = ROOTPATH . 'public/' . ltrim($oldPhoto, '/');
                    if (is_file($fullPath)) { @unlink($fullPath); }
                }
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Formato de imagen no permitido',
                    csrf_token() => csrf_hash(),
                ])->setStatusCode(400);
            }
        }

        // ----- Persistir si hay cambios -----
        if (!empty($data)) {
            $userModel = new UsuarioModel();
            $userModel->update($userId, $data);

            return $this->response->setJSON([
                'success' => true,
                'ruta'    => $data['ruta']  ?? null,
                'estado'  => $data['estado'] ?? null,
                csrf_token() => csrf_hash(), // refresca CSRF para el front
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'No hay datos para actualizar',
            csrf_token() => csrf_hash(),
        ])->setStatusCode(400);
    }

    public function getProfileData()
    {
        $usuario = session('usuario');
        if (!$usuario || empty($usuario['id'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesión expirada o usuario no autenticado',
                csrf_token() => csrf_hash(),
            ])->setStatusCode(401);
        }

        $userId    = (int) $usuario['id'];
        $userModel = new UsuarioModel();
        $user      = $userModel->find($userId);

        $estado = $user['estado'] ?? 'online';

        return $this->response->setJSON([
            'success'      => true,
            'ruta'         => $user['ruta'] ?? null,     // ej: img/perfiles/archivo.jpg
            'estado'       => $estado,                   // ej: online
            'estado_texto' => $this->getStatusText($estado),
            csrf_token()   => csrf_hash(),
        ]);
    }

    private function getStatusText($status)
    {
        $statuses = [
            'online'  => 'En línea',
            'offline' => 'Desconectado',
            'busy'    => 'Ocupado',
            'away'    => 'Ausente',
        ];
        return $statuses[$status] ?? 'En línea';
    }
}
