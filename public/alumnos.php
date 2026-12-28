<?php
include_once __DIR__ . '/../backend/src/Views/mainMenu.php';

$pageTitle = 'Alumnos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . '/../backend/src/Views/head.php'; ?>
</head>
<body>
<?= $mainMenu ?>
<div id="content">
    <div class="container-fluid">
        <div class="page-title">
            <div><h1>Alumnos</h1><p id="totalLine"></p></div>
            <div class="actions">
                <a href="alumnos/altas.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar alumno</a>
            </div>
        </div>
        <div class="table-panel">
            <div class="table-tabs" id="statusTabs" role="group" aria-label="Filtrar por estatus"></div>
            <table class="table table-hover w-100" id="studentTable">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th class="d-none d-md-table-cell">Programa</th>
                        <th class="d-none d-lg-table-cell">Teléfono</th>
                        <th>Estatus</th>
                        <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <form class="modal-content" id="edit_paciente">
            <div class="modal-header">
                <h2 class="modal-title" id="statusModalLabel">Cambiar estatus</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="statusModalBody"></div>
        </form>
    </div>
</div>

<div class="modal fade" id="StutentEditModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="StutentEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <form class="modal-content" id="updateStudent">
            <div class="modal-header">
                <h2 class="modal-title" id="StutentEditModalLabel">Editar alumno</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <?= \Vendor\Schoolarsystem\Core\View::modal('studentEdit.modal.php') ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../backend/src/Views/scripts.php'; ?>
<script type="module" src="js/students/index.js"></script>
</body>
</html>
