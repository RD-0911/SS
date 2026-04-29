<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\PermisosUsuarioModel;

class Auth extends BaseController
{
    protected $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    // --------------------------
    // VISTA LOGIN
    // --------------------------
    public function index()
    {
        return view('auth'); // Vista login
    }

    // --------------------------
    // PROCESAR LOGIN
    // --------------------------
    public function login()
    {
        $session = session();
        $request = $this->request;

        // Validación mínima
        $usuario    = trim((string) $request->getPost('usuario'));
        $contrasena = (string) $request->getPost('contrasena');

        if ($usuario === '' || $contrasena === '') {
            $session->setFlashdata('error', 'Usuario y contraseña son requeridos');
            return redirect()->to(base_url('auth'))->withInput();
        }

        // Buscar usuario
        $user = $this->usuarioModel->where('usuario', $usuario)->first();

        if (!$user || !password_verify($contrasena, $user['contrasena'] ?? '')) {
            $session->setFlashdata('error', 'Usuario o contraseña incorrectos');
            return redirect()->to(base_url('auth'))->withInput();
        }

        // Rehash si cambió el algoritmo
        if (isset($user['contrasena']) && password_needs_rehash($user['contrasena'], PASSWORD_DEFAULT)) {
            $this->usuarioModel->update($user['Id'], [
                'contrasena' => password_hash($contrasena, PASSWORD_DEFAULT),
            ]);
        }

        // Datos de sesión (todo dentro de 'usuario')
        $session->regenerate(true);
        $session->set([
            'usuario' => [
                'id'      => $user['Id'],
                'usuario' => $user['usuario'],
                'nombre'  => $user['Nombre'] ?? null,
                'tipo'    => $user['tipo'] ?? 2,
                'estado'  => $user['estado'] ?? 'online',
                'ruta'    => $user['ruta']   ?? null,
            ],
            'isLoggedIn' => true,
        ]);

        // Redirigir según tipo
        if (($user['tipo'] ?? 2) == 1) {
            return redirect()->to(base_url('panel'));
        } else {
            return redirect()->to(base_url('panel2'));
        }
    }

    // --------------------------
    // VISTA REGISTRO
    // --------------------------
    public function registro()
    {
        return view('registro'); // Vista registro (si la usas)
    }

    // --------------------------
    // GUARDAR USUARIO REGISTRADO
    // --------------------------
    public function guardar()
    {
        $session = session();
        $r       = $this->request;

        $usuario    = trim((string) $r->getPost('usuario'));
        $contrasena = (string) $r->getPost('contrasena');
        $nombre     = $r->getPost('Nombre');
        $celular    = $r->getPost('celular');
        $area       = $r->getPost('Area');
        $correo     = $r->getPost('Correo');

        if ($usuario === '' || $contrasena === '') {
            $session->setFlashdata('error', 'Usuario y contraseña son requeridos');
            return redirect()->to(base_url('registro'))->withInput();
        }

        if ($this->usuarioModel->where('usuario', $usuario)->first()) {
            $session->setFlashdata('error', 'El usuario ya existe');
            return redirect()->to(base_url('registro'))->withInput();
        }

        // Inserta con tipo por defecto = 2 (usuario normal)
        $this->usuarioModel->insert([
            'usuario'    => $usuario,
            'contrasena' => password_hash($contrasena, PASSWORD_DEFAULT),
            'Nombre'     => $nombre,
            'celular'    => $celular,
            'Area'       => $area,
            'Correo'     => $correo,
            'tipo'       => 2,             // siempre usuario normal en registro
            'estado'     => 'online',      // nuevo usuario inicia "en línea"
            'ruta'       => null           // sin foto inicial
        ]);

        $session->setFlashdata('success', 'Registro exitoso, ahora inicia sesión');
        return redirect()->to(base_url('auth'));
    }

    // --------------------------
    // LOGOUT
    // --------------------------
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth'));
    }
}
