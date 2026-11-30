<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermisoFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to(route_to('loginForm'))
                ->with('error', 'Debe iniciar sesión para tener acceso.');
        }

        helper(['permisos', 'sesion']);

        if (puede_alguno((array) $arguments)) {
            return;
        }

        if ($request->isAJAX() || str_contains($request->getHeaderLine('Accept'), 'application/json')) {
            return service('response')->setStatusCode(403)->setJSON([
                'status'  => 403,
                'message' => 'No tiene permiso para realizar esta acción.',
            ]);
        }

        return redirect()->to(ruta_dashboard())
            ->with('error', 'No tiene permisos para acceder a esa sección.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
