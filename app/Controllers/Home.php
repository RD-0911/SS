<?php

namespace App\Controllers;
use App\Models\UsuarioModel;

class Home extends BaseController
{
    protected $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    // ======================
    // Mostrar panel principal y lista de usuarios
    // ======================
    public function index()
    {
        $session = session();
        if (!$session->has('usuario')) {
            return redirect()->to(base_url('auth'));
        }

        $usuarios = $this->usuarioModel->findAll();

        $data = [
            'usuarios' => $usuarios,
            'usuario_sesion' => $session->get('usuario')
        ];

        return view('home', $data);
    }

    // ======================
    // Eliminar usuario
    // ======================
    public function eliminar($id)
    {
        $this->usuarioModel->delete($id);
        session()->setFlashdata('success', 'Usuario eliminado correctamente');
        return redirect()->to(base_url('home'));
    }

    // ======================
    // Mostrar formulario para editar usuario
    // ======================
    public function editar($id)
    {
        $usuario = $this->usuarioModel->find($id);

        if (!$usuario) {
            session()->setFlashdata('error', 'Usuario no encontrado');
            return redirect()->to(base_url('home'));
        }

        return view('editar_usuario', ['usuario' => $usuario]);
    }

    // ======================
    // Guardar cambios del usuario
    // ======================
    public function actualizar($id)
    {
        $session = session();
        $request = \Config\Services::request();
        $usuarioActual = $this->usuarioModel->find($id);

        if (!$usuarioActual) {
            $session->setFlashdata('error', 'Usuario no encontrado');
            return redirect()->to(base_url('home'));
        }

        $data = [
            'usuario' => $request->getPost('usuario'),
            'Nombre'  => $request->getPost('Nombre'),
            'celular' => $request->getPost('celular'),
            'Area'    => $request->getPost('Area'),
            'Correo'  => $request->getPost('Correo')
        ];

        $contrasena = $request->getPost('contrasena');
        if (!empty($contrasena)) {
            $data['contrasena'] = password_hash($contrasena, PASSWORD_DEFAULT);
        }

        $this->usuarioModel->update($id, $data);

        // Si el usuario editado es el mismo de la sesión → refrescar sesión
        if ($session->get('usuario.id') == $id) {
            $usuarioSesion = $session->get('usuario');
            $usuarioSesion = array_merge($usuarioSesion, $data);
            $session->set('usuario', $usuarioSesion);
        }

        $session->setFlashdata('success', 'Usuario actualizado correctamente');
        return redirect()->to(base_url('home'));
    }

    // ======================
    // Obtener rol (tipo) de un usuario [AJAX]
    // ======================
    public function permisosDe($id)
    {
        $usuario = $this->usuarioModel->find($id);

        if (!$usuario) {
            return $this->response->setJSON(['error' => 'Usuario no encontrado']);
        }

        // Devolvemos solo el tipo
        return $this->response->setJSON([
            'tipo' => $usuario['tipo']
        ]);
    }

    // ======================
    // Guardar rol (tipo) de un usuario [AJAX]
    // ======================
    public function guardarPermisos($id)
    {
        $request = $this->request;

        if ($request->getMethod() !== 'post') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Método no permitido'
            ]);
        }

        $usuario = $this->usuarioModel->find($id);
        if (!$usuario) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ]);
        }

        $tipo = $request->getPost('tipo'); // viene del select en el modal

        // Validar tipo
        if (!in_array($tipo, ['1', '2'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tipo de usuario inválido'
            ]);
        }

        $this->usuarioModel->update($id, ['tipo' => $tipo]);

        return $this->response->setJSON(['success' => true]);
    }
}
