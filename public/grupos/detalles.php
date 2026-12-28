<?php
use Vendor\Schoolarsystem\PermissionHelper;

include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

if (!PermissionHelper::canAccess('manage_groups', $userPerms, $isAdmin)) {
    header('Location: ../dashboard.php');
    exit();
}

$pageTitle = 'Detalles del grupo';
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
            <div><h1>Detalles del grupo</h1></div>
            <div class="actions">
                <a href="../grupos.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver a grupos</a>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-body">
                <dl class="facts">
                    <div><dt>Nombre</dt><dd id="groupNameDetails"></dd></div>
                    <div><dt>Clave</dt><dd id="groupKeyDetails"></dd></div>
                    <div><dt>Carrera</dt><dd id="groupCarreerNameDetails"></dd></div>
                    <div><dt>Fecha de inicio</dt><dd id="groupInitialDateDetails"></dd></div>
                    <div><dt>Fecha de término</dt><dd id="groupFinalDateDetails"></dd></div>
                    <div class="wide"><dt>Descripción</dt><dd id="groupDescriptionDetails"></dd></div>
                </dl>
            </div>
        </div>
        <div class="table-panel">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation"><button class="nav-link active" id="studentsList" data-bs-toggle="tab" data-bs-target="#studentListTab" type="button" role="tab" aria-controls="studentListTab" aria-selected="true">Alumnos</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="addStudentTab" data-bs-toggle="tab" data-bs-target="#addStudentToGroup" type="button" role="tab" aria-controls="addStudentToGroup" aria-selected="false">Agregar alumnos</button></li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="studentListTab" role="tabpanel" aria-labelledby="studentsList" tabindex="0">
                    <table class="table table-hover w-100" id="groupStudentsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Alumno</th>
                                <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="tab-pane fade" id="addStudentToGroup" role="tabpanel" aria-labelledby="addStudentTab" tabindex="0">
                    <form class="p-4" id="addStudentGroupForm">
                        <div>
                            <label class="form-label" for="studentIdGroup">Alumnos sin grupo</label>
                            <select class="form-select" id="studentIdGroup" name="studentIdGroup[]" multiple>

                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Agregar al grupo</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/groups/index.js"></script>
<script type="module" src="../js/groupsDetails.js"></script>
</body>
</html>
