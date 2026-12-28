<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Solicitudes de inscripción';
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
            <div><h1>Solicitudes de inscripción</h1><p>Revisa el número de control antes de aprobar una solicitud.</p></div>
        </div>
        <div class="table-panel">
            <table class="table table-hover w-100" id="newAdmissionsTable">
                <thead>
                    <tr>
                        <th>Acción</th>
                        <th>No. control</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Género</th>
                        <th>Fecha de nacimiento</th>
                        <th>Lugar de nacimiento</th>
                        <th>Nacionalidad</th>
                        <th>CURP</th>
                        <th class="text-end">Edad</th>
                        <th>Estado civil</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Correo electrónico</th>
                        <th>Últimos estudios</th>
                        <th>Programa</th>
                        <th>Documento</th>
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
                <div id="admissionStudentEditModalFields"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/admissions/index.js"></script>
</body>
</html>
