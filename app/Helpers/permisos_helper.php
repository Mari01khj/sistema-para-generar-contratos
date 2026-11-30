<?php

if (! function_exists('puede')) {
    function puede(string $permiso): bool
    {
        static $cache = [];

        if (! session()->get('isLoggedIn')) {
            return false;
        }

        if ((int) session()->get('rol_id') === 1) {
            return true;
        }

        $id = (int) session()->get('usuario_id');

        if (! isset($cache[$id])) {
            $usuario    = (new \App\Models\UserModel())->select('permisos, activo')->find($id);
            $cache[$id] = ($usuario && (int) $usuario['activo'] === 1)
                ? \App\Models\UserModel::decodificarPermisos($usuario['permisos'] ?? null)
                : [];
        }

        return in_array($permiso, $cache[$id], true);
    }
}

if (! function_exists('puede_alguno')) {
    function puede_alguno(array $permisos): bool
    {
        foreach ($permisos as $permiso) {
            if (puede($permiso)) {
                return true;
            }
        }

        return false;
    }
}
