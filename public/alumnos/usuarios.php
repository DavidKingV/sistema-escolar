<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Usuarios de alumnos';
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
            <div><h1>Usuarios de alumnos</h1></div>
            <div class="actions">
                <a href="altas.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Agregar alumno</a>
            </div>
        </div>
        <div class="table-panel">
            <header><h2>Cuentas locales</h2></header>
            <table class="table table-hover w-100" id="studentsUsersTable">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th class="d-none d-sm-table-cell">Usuario</th>
                        <th>Estado</th>
                        <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                        <th class="text-end">Cuenta de Microsoft</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
        <div class="mt-3"></div>
        <div class="table-panel">
            <header><h2>Cuentas de Microsoft</h2></header>
            <table class="table table-hover w-100" id="studentsMicrosoftUsersTable">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">ID</th>
                        <th>Alumno</th>
                        <th class="d-none d-sm-table-cell">Correo electrónico</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="StutentUserModal" tabindex="-1" aria-labelledby="StutentUserModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <form class="modal-content" id="addStudentsUsers">
            <div class="modal-header">
                <h2 class="modal-title" id="StutentUserModalTitle">Crear usuario</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <?= \Vendor\Schoolarsystem\Core\View::modal('studentUserAdd.modal.php') ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="submitUser">Crear usuario</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="StutentUserEditModal" tabindex="-1" aria-labelledby="StutentUserEditModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <form class="modal-content" id="editStudentsUsers">
            <div class="modal-header">
                <h2 class="modal-title" id="StutentUserEditModalTitle">Editar usuario</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <?= \Vendor\Schoolarsystem\Core\View::modal('studentUserEdit.modal.php') ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary" id="submitEditUserStudent">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="toMicrosoftModal" tabindex="-1" aria-labelledby="toMicrosoftModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="toMicrosoftModalTitle">Asociar cuenta de Microsoft</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <?= \Vendor\Schoolarsystem\Core\View::modal('microsoftUser.modal.php') ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/students/index.js"></script>
<script type="module" src="../js/students/users/index.js"></script>
</body>
</html>
