<?php
include_once __DIR__ . '/../backend/src/Views/mainMenu.php';

$pageTitle = 'Grupos';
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
            <div><h1>Grupos</h1></div>
            <div class="actions">
                <a href="grupos/altas.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar grupo</a>
            </div>
        </div>
        <div class="table-panel">
            <table class="table table-hover w-100" id="groupsTable">
                <thead>
                    <tr>
                        <th>Grupo</th>
                        <th class="d-none d-md-table-cell">Carrera</th>
                        <th>Alumnos</th>
                        <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="GroupsEditModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="GroupsEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <div class="modal-content">
            <div class="loader" id="groupEditLoader">
                <div class="spinner-border text-primary" role="status"></div>
                <span class="text-muted">Cargando...</span>
            </div>
            <div class="modal-header">
                <h2 class="modal-title" id="GroupsEditModalLabel">Editar grupo</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="modalBodyEditGroup"></div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../backend/src/Views/scripts.php'; ?>
<script type="module" src="js/groups/index.js"></script>
</body>
</html>
