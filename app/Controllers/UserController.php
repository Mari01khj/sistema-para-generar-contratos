<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('catalogos/UsuariosView', [
            'titulo'   => 'Catálogo de Usuarios',
            'permisos' => UserModel::PERMISOS,
        ]);
    }

    public function listar()
    {
        $usuarios = $this->userModel
            ->select('id, rol_id, nombre, correo, activo, permisos')
            ->findAll();

        foreach ($usuarios as &$usuario) {
            $usuario['permisos'] = UserModel::decodificarPermisos($usuario['permisos'] ?? null);
        }

        return $this->response->setJSON($usuarios);
    }

    private function datosPermitidos(array $entrada): array
    {
        $datos = array_intersect_key($entrada, array_flip(['rol_id', 'nombre', 'correo', 'password_hash', 'activo']));

        if (array_key_exists('password_hash', $datos) && trim((string) $datos['password_hash']) === '') {
            unset($datos['password_hash']);
        }

        if (isset($datos['rol_id'])) {
            $datos['rol_id'] = (int) $datos['rol_id'];
        }

        if (array_key_exists('rol_id', $datos) || array_key_exists('permisos', $entrada)) {
            $esAdmin = isset($datos['rol_id']) && $datos['rol_id'] === 1;
            $datos['permisos'] = $esAdmin ? null : UserModel::codificarPermisos($entrada['permisos'] ?? []);
        }

        return $datos;
    }

    public function create()
    {
        $entrada = $this->request->getJSON(true) ?? $this->request->getPost();

        if (empty($entrada)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'No se recibieron datos.'
            ]);
        }

        $data = $this->datosPermitidos($entrada);
        $data['activo'] = $data['activo'] ?? 1;

        if (! in_array($data['rol_id'] ?? 0, [1, 2], true) || empty($data['password_hash'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Indique un rol válido (1 o 2) y una contraseña.'
            ]);
        }

        if ($this->userModel->insert($data)) {
            return $this->response->setStatusCode(201)->setJSON([
                'status'  => 201,
                'message' => 'Usuario registrado correctamente',
                'id'      => $this->userModel->getInsertID()
            ]);
        }

        return $this->response->setStatusCode(400)->setJSON([
            'status'  => 400,
            'message' => implode(' ', $this->userModel->errors()) ?: 'No se pudo registrar el usuario.',
            'errors'  => $this->userModel->errors()
        ]);
    }

    public function update($id = null)
    {
        if ($id === null || ! $this->userModel->find($id)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 404,
                'message' => 'Usuario no encontrado.'
            ]);
        }

        $entrada = $this->request->getJSON(true);

        if (empty($entrada)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'No se enviaron datos para actualizar.'
            ]);
        }

        $data = $this->datosPermitidos($entrada);

        if (isset($data['rol_id']) && ! in_array($data['rol_id'], [1, 2], true)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'Rol no válido.'
            ]);
        }

        if ((int) $id === (int) session()->get('usuario_id') && isset($data['rol_id']) && $data['rol_id'] !== 1) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 400,
                'message' => 'No puede quitarse a sí mismo el rol de administrador.'
            ]);
        }

        if ($this->userModel->update($id, $data)) {
            return $this->response->setStatusCode(200)->setJSON([
                'status'  => 200,
                'message' => 'Usuario actualizado correctamente.'
            ]);
        }

        return $this->response->setStatusCode(400)->setJSON([
            'status'  => 400,
            'message' => implode(' ', $this->userModel->errors()) ?: 'No se pudo actualizar el usuario.',
            'errors'  => $this->userModel->errors()
        ]);
    }

    //METODO PARA ELIMINAR UN USUARIO
public function delete($id = null)
{
        if ($id === null || !$this->userModel->find($id)) 
        {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 404,
                'message' => 'Usuario no encontrado.'
            ]);
        }

        if ($this->userModel->delete($id)) 
        {
            return $this->response->setStatusCode(200)->setJSON([
                'status'  => 200,
                'message' => 'Usuario eliminado correctamente.'
            ]);
        }

        return $this->response->setStatusCode(400)->setJSON([
            'status'  => 400,
            'message' => 'Ocurrió un error al eliminar el usuario.'
        ]);
    }
}