<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Duplicados';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . '/../../backend/src/Views/head.php'; ?>
</head>
<body>
<?= $mainMenu ?>
<div id="content">
    <div class="container-fluid">
        <div class="page-title">
            <div><h1>Duplicados</h1><p>Alumnos inscritos en más de un grupo de carrera.</p></div>
            <div class="actions">
                <button type="button" class="btn btn-secondary" id="btnRefreshDuplicates"><i class="bi bi-arrow-clockwise"></i> Actualizar</button>
            </div>
        </div>
        <div class="table-panel">
            <table class="table table-hover w-100" id="duplicatesTable">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th>Grupos</th>
                        <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="duplicatesModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="duplicatesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="duplicatesModalLabel">Resolver duplicado</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="groupDuplicatesModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnSaveDuplicate" disabled>Confirmar grupo</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/groups/index.js"></script>
</body>
</html>
