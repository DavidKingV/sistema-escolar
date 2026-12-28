<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Usuarios de profesores';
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
            <div><h1>Usuarios de profesores</h1></div>
            <div class="actions">
                <a href="altas.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar profesor</a>
            </div>
        </div>
        <div class="table-panel">
            <table class="table table-hover w-100" id="teacherUsersTable">
                <thead>
                    <tr>
                        <th>Profesor</th>
                        <th>Usuario</th>
                        <th>Estado</th>
                        <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="teacherUserModal" tabindex="-1" aria-labelledby="teacherUserModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <form class="modal-content" id="addTeachersUsers">
            <div class="modal-header">
                <h2 class="modal-title" id="teacherUserModalTitle">Crear usuario</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div id="teacherUserAddModalFields"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="submitUser">Crear usuario</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="TeacherUserEditModal" tabindex="-1" aria-labelledby="TeacherUserEditModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <form class="modal-content" id="editTeachersUsers">
            <div class="modal-header">
                <h2 class="modal-title" id="TeacherUserEditModalTitle">Editar usuario</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div id="teacherUserEditModalFields"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="submitEditUserTeacher">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/teachers/index.js"></script>
</body>
</html>
