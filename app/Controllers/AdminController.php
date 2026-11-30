<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\AreasModel;
use App\Models\ProveedoresModel;
use App\Models\TipoContrato;
use App\Models\ContratosModel;
use App\Models\FuentesFinanciamientoModel;
use App\Models\UserModel;
use App\Models\BienesServiciosModel;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $proveedorModel = new ProveedoresModel();
        $areaModel      = new AreasModel();
        $tipoContrato = new TipoContrato();
        $contratosModel = new ContratosModel();
        $fuenteModel    = new FuentesFinanciamientoModel();
        $usuarioModel   = new UserModel();
        $bienModel      = new BienesServiciosModel();

        $data = [
            'titulo'            => 'Panel de Control - Administrador',
            'rol_id'            => session()->get('rol_id'),
            'total_proveedores' => $proveedorModel->countAllResults(),
            'total_areas'       => $areaModel->countAllResults(),
            'total_tipos'       => $tipoContrato->countAllResults(),
            'total_contratos'   => $contratosModel->whereIn('estado', ['borrador', 'en_correccion'])->countAllResults(),
            'total_fuentes'     => $fuenteModel->countAllResults(),
            'total_usuarios'    => $usuarioModel->countAllResults(),
            'total_bienes'      => $bienModel->countAllResults()
        ];
        $data['filtros'] = $this->opcionesFiltros($contratosModel);

        return view('admin/dashboard', $data);
    }

    public function datosGrafica()
    {
        $agrupar = (string) $this->request->getGet('agrupar');
        $siglas  = trim((string) $this->request->getGet('siglas'));
        $anio    = (int) $this->request->getGet('anio');

        $consulta = (new ContratosModel())
            ->select('contratos.folio, contratos.estado, contratos.created_at, contratos.fuente_financiamiento_id, contratos.proveedor_id, contratos.tipo_contrato_id')
            ->select('fuentes_financiamiento.clave as fuente, proveedores.razon_social as proveedor, tipos_contrato.nombre as tipo')
            ->join('fuentes_financiamiento', 'fuentes_financiamiento.id = contratos.fuente_financiamiento_id', 'left')
            ->join('proveedores', 'proveedores.id = contratos.proveedor_id', 'left')
            ->join('tipos_contrato', 'tipos_contrato.id = contratos.tipo_contrato_id', 'left');

        foreach (['fuente_financiamiento_id' => 'fuente_id', 'proveedor_id' => 'proveedor_id', 'tipo_contrato_id' => 'tipo_id'] as $columna => $parametro) {
            $valor = (int) $this->request->getGet($parametro);
            if ($valor > 0) {
                $consulta->where('contratos.' . $columna, $valor);
            }
        }

        $estado = (string) $this->request->getGet('estado');
        if (isset(ContratosModel::ESTADOS[$estado])) {
            $consulta->where('contratos.estado', $estado);
        }

        if ($anio > 0) {
            $consulta->where('contratos.created_at >=', $anio . '-01-01 00:00:00')
                ->where('contratos.created_at <', ($anio + 1) . '-01-01 00:00:00');
        }

        $grupos = [];
        $total  = 0;

        foreach ($consulta->findAll() as $fila) {
            $siglasFila = $this->siglasDelFolio($fila['folio']);

            if ($siglas !== '' && $siglasFila !== $siglas) {
                continue;
            }

            [$clave, $etiqueta] = match ($agrupar) {
                'proveedor' => [$fila['proveedor_id'], $fila['proveedor'] ?? 'Sin proveedor'],
                'tipo'      => [$fila['tipo_contrato_id'], $fila['tipo'] ?? 'Sin tipo'],
                'siglas'    => [$siglasFila, $siglasFila ?: 'Sin siglas'],
                'estado'    => [$fila['estado'], ContratosModel::ESTADOS[$fila['estado']][0] ?? $fila['estado']],
                'mes'       => [substr((string) $fila['created_at'], 0, 7), substr((string) $fila['created_at'], 0, 7)],
                default     => [$fila['fuente_financiamiento_id'], $fila['fuente'] ?? 'Sin fuente'],
            };

            $grupos[$clave]['etiqueta'] = $etiqueta;
            $grupos[$clave]['valor']    = ($grupos[$clave]['valor'] ?? 0) + 1;
            $total++;
        }

        if ($agrupar === 'mes') {
            ksort($grupos);
        } else {
            uasort($grupos, static fn ($a, $b) => $b['valor'] <=> $a['valor']);
        }

        return $this->response->setJSON([
            'total'     => $total,
            'claves'    => array_map('strval', array_keys($grupos)),
            'etiquetas' => array_column($grupos, 'etiqueta'),
            'valores'   => array_column($grupos, 'valor'),
        ]);
    }

    private function siglasDelFolio(string $folio): string
    {
        return preg_match('/\/([^\/]+)-\d+\/\d{4}$/', $folio, $m) ? $m[1] : '';
    }

    private function opcionesFiltros(ContratosModel $contratosModel): array
    {
        $folios = $contratosModel->select('folio, created_at')->findAll();

        $siglas = [];
        $anios  = [];
        foreach ($folios as $fila) {
            $sigla = $this->siglasDelFolio($fila['folio']);
            if ($sigla !== '') {
                $siglas[$sigla] = $sigla;
            }
            $anios[substr((string) $fila['created_at'], 0, 4)] = substr((string) $fila['created_at'], 0, 4);
        }
        ksort($siglas);
        krsort($anios);

        return [
            'fuentes'     => (new FuentesFinanciamientoModel())->select('id, clave, nombre')->orderBy('clave')->findAll(),
            'proveedores' => (new ProveedoresModel())->select('id, razon_social')->orderBy('razon_social')->findAll(),
            'tipos'       => (new TipoContrato())->select('id, nombre')->orderBy('nombre')->findAll(),
            'siglas'      => array_values($siglas),
            'anios'       => array_values(array_filter($anios)),
        ];
    }
}
