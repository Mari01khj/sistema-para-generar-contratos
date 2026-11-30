<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

/**
 * Carga todos los datos iniciales del sistema con un solo comando:
 *     php spark db:seed DatabaseSeeder
 *
 * Se puede correr más de una vez: si un registro ya existe, no lo repite.
 */
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Roles (el id importa: 1 = Administrador, 2 = Operador)
        $roles = [
            ['id' => 1, 'nombre' => 'Administrador', 'descripcion' => 'Gestiona catálogos, tipos de contrato, usuarios y contratos'],
            ['id' => 2, 'nombre' => 'Operador', 'descripcion' => 'Captura y consulta contratos'],
        ];
        foreach ($roles as $rol) {
            if ($this->db->table('roles')->where('id', $rol['id'])->countAllResults() === 0) {
                $this->db->table('roles')->insert($rol);
            }
        }

        // 2. Usuarios iniciales (UserModel cifra la contraseña al guardar)
        $usuarios = new UserModel();
        $iniciales = [
            ['rol_id' => 1, 'nombre' => 'Administrador', 'correo' => 'admin@contratos.com', 'password_hash' => 'Admin123', 'activo' => 1],
            ['rol_id' => 2, 'nombre' => 'Operador', 'correo' => 'operador@contratos.com', 'password_hash' => 'Operador123', 'activo' => 1],
        ];
        foreach ($iniciales as $u) {
            if ($usuarios->where('correo', $u['correo'])->countAllResults() === 0) {
                $usuarios->insert($u);
            }
        }

        // 3. Catálogos
        $this->call(AreasRealesSeeder::class);
        $this->call(FuentesFinanciamientoSeeder::class);
        $this->call(Proveedores::class);
        $this->call(BienesServiciosSeeder::class); // también carga UnidadesMedidaSeeder
    }
}
