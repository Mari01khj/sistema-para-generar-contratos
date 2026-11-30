<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('/') ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-file-contract"></i>
        </div>
        <div class="sidebar-brand-text mx-3">CONTRATOS</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="<?= base_url('/') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Gestión</div>

    <?php
    helper('permisos');
    $esAdmin  = (int) session()->get('rol_id') === 1;
    $opciones = [
        'catalogo_proveedores' => ['proveedores', 'Proveedores'],
        'catalogo_areas'       => ['areas', 'Áreas'],
        'catalogo_tipos'       => ['tipos-contrato', 'Tipos de Contrato'],
        'catalogo_fuentes'     => ['fuentes-financiamiento', 'Fuentes de Financiamiento'],
        'catalogo_unidades'    => ['unidades-medida', 'Unidades de Medida'],
        'catalogo_bienes'      => ['bienes-servicios', 'Bienes y Servicios'],
    ];
    $visibles = array_filter($opciones, static fn ($k) => puede($k), ARRAY_FILTER_USE_KEY);
    ?>
    <?php if ($esAdmin || $visibles): ?>
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCatalogos" aria-expanded="true" aria-controls="collapseCatalogos">
                <i class="fas fa-fw fa-folder"></i>
                <span>Catálogos</span>
            </a>
            <div id="collapseCatalogos" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <?php foreach ($visibles as [$ruta, $etiqueta]): ?>
                        <a class="collapse-item" href="<?= base_url($ruta) ?>"><?= esc($etiqueta) ?></a>
                    <?php endforeach; ?>
                    <?php if ($esAdmin): ?>
                        <a class="collapse-item" href="<?= base_url('usuarios') ?>">Usuarios</a>
                    <?php endif; ?>
                </div>
            </div>
        </li>
    <?php endif; ?>

    <!-- SECCIÓN CONTRATOS (Admin y Operador) -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseContratos" aria-expanded="true" aria-controls="collapseContratos">
            <i class="fas fa-fw fa-file-signature"></i>
            <span>Contratos</span>
        </a>
        <div id="collapseContratos" class="collapse" aria-labelledby="headingContratos" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= base_url('contratos') ?>">Ver Contratos</a>
                <a class="collapse-item" href="<?= base_url('contratos/nuevo') ?>">Generar Contrato</a>
            </div>
        </div>
    </li>

    <!-- OPCIÓN PARA OPERADOR -->
    <?php if ((int) session()->get('rol_id') === 2): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('perfil') ?>">
                <i class="fas fa-fw fa-user"></i>
                <span>Mis Datos</span>
            </a>
        </li>
    <?php endif; ?>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>