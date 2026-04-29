<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Verifica si existe la sesión
        if (! session()->has('usuario')) {
            // Limpieza mínima de seguridad (evita restos de sesión)
            session()->destroy();

            // Redirige a login
            return redirect()
                ->to('/auth')
                ->with('error', 'Inicia sesión para continuar');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
{
    // Cabeceras para evitar cache y BFCache
    $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    $response->setHeader('Pragma', 'no-cache');
    $response->setHeader('Expires', '0');
    $response->setHeader('Vary', 'User-Agent'); // ayuda a invalidar BFCache en Chrome/Safari
}

}
