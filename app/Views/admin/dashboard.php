<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Panel de Control - Administrador</h1>
</div>

<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Contratos Activos</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($total_contratos ?? 0) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-contract fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Proveedores</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($total_proveedores ?? 0) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-truck fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Áreas Registradas</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($total_areas ?? 0) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-building fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Tipos de Contrato</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($total_tipos ?? 0) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-signature fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Fuentes de Financiamiento</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($total_fuentes ?? 0) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tasks fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Usuarios Registrados</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($total_usuarios ?? 0) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Bienes y Servicios</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= esc($total_bienes ?? 0) ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-boxes fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Contratos</h6>
        <div class="btn-group btn-group-sm" role="group" id="grupoTipoGrafica">
            <button type="button" class="btn btn-outline-primary active" data-tipo="bar"><i class="fas fa-chart-bar"></i> Barras</button>
            <button type="button" class="btn btn-outline-primary" data-tipo="doughnut"><i class="fas fa-chart-pie"></i> Dona</button>
        </div>
    </div>
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-lg-2 col-md-4">
                <label class="small mb-1">Fuente</label>
                <select class="form-control form-control-sm filtro-grafica" id="fltFuente" data-dimension="fuente">
                    <option value="">Todas</option>
                    <?php foreach ($filtros['fuentes'] as $f): ?>
                        <option value="<?= $f['id'] ?>"><?= esc($f['clave']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group col-lg-2 col-md-4">
                <label class="small mb-1">Proveedor</label>
                <select class="form-control form-control-sm filtro-grafica" id="fltProveedor" data-dimension="proveedor">
                    <option value="">Todos</option>
                    <?php foreach ($filtros['proveedores'] as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= esc($p['razon_social']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group col-lg-2 col-md-4">
                <label class="small mb-1">Tipo de contrato</label>
                <select class="form-control form-control-sm filtro-grafica" id="fltTipo" data-dimension="tipo">
                    <option value="">Todos</option>
                    <?php foreach ($filtros['tipos'] as $t): ?>
                        <option value="<?= $t['id'] ?>"><?= esc($t['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group col-lg-2 col-md-4">
                <label class="small mb-1">Siglas</label>
                <select class="form-control form-control-sm filtro-grafica" id="fltSiglas" data-dimension="siglas">
                    <option value="">Todas</option>
                    <?php foreach ($filtros['siglas'] as $sg): ?>
                        <option value="<?= esc($sg, 'attr') ?>"><?= esc($sg) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group col-lg-2 col-md-4">
                <label class="small mb-1">Estado</label>
                <select class="form-control form-control-sm filtro-grafica" id="fltEstado" data-dimension="estado">
                    <option value="">Todos</option>
                    <?php foreach (\App\Models\ContratosModel::ESTADOS as $clave => [$etiqueta]): ?>
                        <option value="<?= $clave ?>"><?= esc($etiqueta) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group col-lg-2 col-md-4">
                <label class="small mb-1">Año</label>
                <select class="form-control form-control-sm filtro-grafica" id="fltAnio" data-dimension="mes">
                    <option value="">Todos</option>
                    <?php foreach ($filtros['anios'] as $a): ?>
                        <option value="<?= esc($a, 'attr') ?>"><?= esc($a) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
            <div>
                <span class="small text-muted mr-2">Agrupar por:</span>
                <div class="btn-group btn-group-sm" role="group" id="grupoAgrupar">
                    <button type="button" class="btn btn-outline-secondary active" data-agrupar="fuente">Fuente</button>
                    <button type="button" class="btn btn-outline-secondary" data-agrupar="proveedor">Proveedor</button>
                    <button type="button" class="btn btn-outline-secondary" data-agrupar="tipo">Tipo</button>
                    <button type="button" class="btn btn-outline-secondary" data-agrupar="siglas">Siglas</button>
                    <button type="button" class="btn btn-outline-secondary" data-agrupar="estado">Estado</button>
                    <button type="button" class="btn btn-outline-secondary" data-agrupar="mes">Mes</button>
                </div>
            </div>
            <div class="mt-2 mt-md-0">
                <span class="h4 font-weight-bold text-primary mb-0" id="totalGrafica">0</span>
                <span class="text-muted">contratos</span>
                <button type="button" class="btn btn-link btn-sm" id="btnLimpiarFiltros"><i class="fas fa-undo"></i> Limpiar filtros</button>
            </div>
        </div>

        <div class="small text-muted mb-2">Haz clic en una barra o sección para filtrar por ese valor.</div>

        <div style="position: relative; height: 340px;">
            <canvas id="graficaContratos"></canvas>
            <div id="graficaVacia" class="text-center text-muted d-none" style="position: absolute; inset: 0; padding-top: 120px;">
                No hay contratos con esos filtros.
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('vendor/chart.js/Chart.bundle.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paleta = ['#003459', '#007ea7', '#00a8e8', '#5fa8d3', '#1b4965', '#62b6cb', '#2a9d8f', '#8ecae6', '#6c757d', '#bee9e8'];
    const filtros = {
        fuente_id: document.getElementById('fltFuente'),
        proveedor_id: document.getElementById('fltProveedor'),
        tipo_id: document.getElementById('fltTipo'),
        siglas: document.getElementById('fltSiglas'),
        estado: document.getElementById('fltEstado'),
        anio: document.getElementById('fltAnio')
    };
    const dimensionAFiltro = { fuente: 'fuente_id', proveedor: 'proveedor_id', tipo: 'tipo_id', siglas: 'siglas', estado: 'estado' };
    let agrupar = 'fuente';
    let tipoGrafica = 'bar';
    let grafica = null;
    let claves = [];

    function parametros() {
        const p = new URLSearchParams({ agrupar: agrupar });
        Object.keys(filtros).forEach(k => { if (filtros[k].value) p.set(k, filtros[k].value); });
        return p.toString();
    }

    function dibujar(datos) {
        const colores = datos.etiquetas.map((_, i) => paleta[i % paleta.length]);
        const esBarra = tipoGrafica === 'bar';

        if (grafica) grafica.destroy();

        grafica = new Chart(document.getElementById('graficaContratos'), {
            type: tipoGrafica,
            data: {
                labels: datos.etiquetas,
                datasets: [{ label: 'Contratos', data: datos.valores, backgroundColor: colores, borderWidth: esBarra ? 0 : 2 }]
            },
            options: {
                maintainAspectRatio: false,
                legend: { display: !esBarra, position: 'right' },
                scales: esBarra ? { yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }], xAxes: [{ gridLines: { display: false } }] } : {},
                tooltips: { callbacks: { label: (item, d) => ' ' + d.datasets[0].data[item.index] + ' contrato(s)' } },
                onHover: (e, elementos) => { e.target.style.cursor = elementos.length ? 'pointer' : 'default'; },
                onClick: (e, elementos) => {
                    if (!elementos.length) return;
                    aplicarFiltro(claves[elementos[0]._index]);
                }
            }
        });
    }

    function aplicarFiltro(clave) {
        if (agrupar === 'mes') {
            filtros.anio.value = String(clave).substring(0, 4);
        } else {
            const campo = filtros[dimensionAFiltro[agrupar]];
            if (![...campo.options].some(o => o.value === String(clave))) return;
            campo.value = String(clave);
        }
        cargar();
    }

    function cargar() {
        fetch('<?= base_url('admin/dashboard/datos') ?>?' + parametros(), { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(datos => {
                claves = datos.claves;
                document.getElementById('totalGrafica').textContent = datos.total;
                document.getElementById('graficaVacia').classList.toggle('d-none', datos.total > 0);
                dibujar(datos);
            })
            .catch(e => console.error('Error cargando la gráfica:', e));
    }

    Object.values(filtros).forEach(sel => sel.addEventListener('change', cargar));

    document.getElementById('grupoAgrupar').addEventListener('click', function (e) {
        const boton = e.target.closest('button[data-agrupar]');
        if (!boton) return;
        agrupar = boton.dataset.agrupar;
        this.querySelectorAll('button').forEach(b => b.classList.toggle('active', b === boton));
        cargar();
    });

    document.getElementById('grupoTipoGrafica').addEventListener('click', function (e) {
        const boton = e.target.closest('button[data-tipo]');
        if (!boton) return;
        tipoGrafica = boton.dataset.tipo;
        this.querySelectorAll('button').forEach(b => b.classList.toggle('active', b === boton));
        cargar();
    });

    document.getElementById('btnLimpiarFiltros').addEventListener('click', function () {
        Object.values(filtros).forEach(sel => { sel.value = ''; });
        cargar();
    });

    cargar();
});
</script>

<?= $this->endSection() ?>