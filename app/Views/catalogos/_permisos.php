<?php
$grupos = ['catalogos' => 'Catálogos que puede editar', 'contratos' => 'Contratos'];
?>
<div class="bloque-permisos border rounded p-3 mb-3" id="<?= $pre ?>bloquePermisos">
    <label class="font-weight-bold mb-2">Permisos del operador</label>
    <?php foreach ($grupos as $grupo => $titulo): ?>
        <div class="small text-uppercase text-muted mt-2"><?= esc($titulo) ?></div>
        <?php if ($grupo === 'catalogos'): ?>
            <div class="custom-control custom-checkbox mb-1">
                <input type="checkbox" class="custom-control-input" id="<?= $pre ?>todosCatalogos">
                <label class="custom-control-label font-weight-bold" for="<?= $pre ?>todosCatalogos">Todos los catálogos</label>
            </div>
        <?php endif; ?>
        <?php foreach ($permisos as $clave => [$etiqueta, $g]): ?>
            <?php if ($g !== $grupo) continue; ?>
            <div class="custom-control custom-checkbox mb-1 <?= $grupo === 'catalogos' ? 'ml-3' : '' ?>">
                <input type="checkbox" class="custom-control-input permiso-<?= $pre ?>" data-grupo="<?= $g ?>"
                    id="<?= $pre . $clave ?>" value="<?= $clave ?>">
                <label class="custom-control-label" for="<?= $pre . $clave ?>"><?= esc($etiqueta) ?></label>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>
</div>
