<?php
include_once __DIR__ . '/../backend/src/Views/mainMenu.php';

$pageTitle = 'Materias';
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
            <div><h1>Materias</h1></div>
            <div class="actions">
                <a href="materias/altas.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar materia</a>
            </div>
        </div>
        <div class="table-panel">
            <table class="table table-hover w-100" id="subjectsTable">
                <thead>
                    <tr>
                        <th>Materia</th>
                        <th class="d-none d-md-table-cell">Carrera</th>
                        <th class="d-none d-lg-table-cell">Descripción</th>
                        <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="SubjectsEditModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="SubjectsEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <form class="modal-content" id="updateSubject">
            <div class="loader" id="subjectEditLoader">
                <div class="spinner-border text-primary" role="status"></div>
                <span class="text-muted">Cargando...</span>
            </div>
            <div class="modal-header">
                <h2 class="modal-title" id="SubjectsEditModalLabel">Editar materia</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div id="subjectEditModalFields"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="saveSubjectChanges">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="SubjectsChildAddModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="SubjectsChildAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <form class="modal-content" id="addSubjectChild">
            <div class="modal-header">
                <h2 class="modal-title" id="SubjectsChildAddModalLabel">Agregar submateria</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div id="subjectChildAddModalFields"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar submateria</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="childSubjectsModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="childSubjectsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <form class="modal-content" id="subjectChildInfo">
            <div class="loader" id="subjectChildEditLoader">
                <div class="spinner-border text-primary" role="status"></div>
                <span class="text-muted">Cargando...</span>
            </div>
            <div class="modal-header">
                <h2 class="modal-title" id="childSubjectsModalLabel">Submateria</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div id="subjectChildDetailsModalFields"></div>
            </div>
            <div class="modal-footer">
                <button type="button" id="deleteSubjectChildById" class="btn btn-secondary text-danger me-auto">Eliminar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" id="updateSubjectChild" class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../backend/src/Views/scripts.php'; ?>
<script type="module" src="js/subjects/index.js"></script>
</body>
</html>
