<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PermisosUsuarios extends Migration
{
    public function up()
    {
        $this->forge->addColumn('usuarios', [
            'permisos' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('usuarios', 'permisos');
    }
}
