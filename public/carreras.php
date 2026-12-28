<?php
include_once __DIR__ . '/../backend/src/Views/mainMenu.php';

$pageTitle = 'Carreras';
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
            <div><h1>Carreras</h1></div>
            <div class="actions">
                <a href="carreras/altas.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar carrera</a>
            </div>
        </div>
        <div class="table-panel">
            <table class="table table-hover w-100" id="carreersTable">
                <thead>
                    <tr>
                        <th>Carrera</th>
                        <th class="d-none d-md-table-cell">Área</th>
                        <th class="d-none d-md-table-cell">Subárea</th>
                        <th>Materias</th>
                        <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="CareerEditModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="CareerEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <form class="modal-content" id="updateCareer">
            <div class="loader" id="careerEditLoader">
                <div class="spinner-border text-primary" role="status"></div>
                <span class="text-muted">Cargando...</span>
            </div>
            <div class="modal-header">
                <h2 class="modal-title" id="CareerEditModalLabel">Editar carrera</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div id="careerEditModalFields"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="saveCareerChanges">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="subjectsModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="subjectsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="subjectsModalLabel">Materias de la carrera</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="subjectsModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../backend/src/Views/scripts.php'; ?>
<script type="module" src="js/carreers/index.js"></script>
<script type="module" src="js/careers.js"></script>
</body>
</html>
