<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    public const PERMISOS = [
        'catalogo_proveedores' => ['Proveedores', 'catalogos'],
        'catalogo_areas'       => ['Áreas', 'catalogos'],
        'catalogo_tipos'       => ['Tipos de contrato y campos', 'catalogos'],
        'catalogo_fuentes'     => ['Fuentes de financiamiento', 'catalogos'],
        'catalogo_unidades'    => ['Unidades de medida', 'catalogos'],
        'catalogo_bienes'      => ['Bienes y servicios', 'catalogos'],
        'contratos_reabrir'    => ['Reabrir contratos finalizados', 'contratos'],
    ];

    public static function decodificarPermisos(?string $json): array
    {
        $lista = $json ? json_decode($json, true) : [];

        return is_array($lista)
            ? array_values(array_intersect($lista, array_keys(self::PERMISOS)))
            : [];
    }

    public static function codificarPermisos($lista): ?string
    {
        $lista = is_array($lista) ? array_values(array_intersect($lista, array_keys(self::PERMISOS))) : [];

        return $lista ? json_encode($lista) : null;
    }

    protected $table            = 'usuarios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'rol_id',
        'nombre',
        'correo',
        'password_hash',
        'activo',
        'permisos'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = ['hashPassword'];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password_hash'])) {
            $data['data']['password_hash'] = password_hash($data['data']['password_hash'], PASSWORD_DEFAULT);
        }
        return $data;
    }
    public function obtenerPorCorreo(string $correo): ?array
    {
        return $this->where('correo', $correo)
                      ->where('activo', 1)
                      ->first();
    }
}
