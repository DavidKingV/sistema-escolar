<?php
use Vendor\Schoolarsystem\PermissionHelper;

include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

if (!PermissionHelper::canAccess('add_groups', $userPerms, $isAdmin)) {
    header('Location: ../dashboard.php');
    exit();
}

$pageTitle = 'Agregar grupo';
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
            <div><h1>Agregar grupo</h1><p>Los campos con * son obligatorios.</p></div>
        </div>
        <form class="card" id="addGroups">
            <section class="form-section">
                <header><h2>Datos del grupo</h2><p>La clave identifica al grupo en listas y horarios.</p></header>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="carreerNameGroup">Carrera <span class="text-danger" aria-hidden="true">*</span></label>
                        <select class="form-select" id="carreerNameGroup" name="carreerNameGroup">
                            <option value="0">Selecciona una opción</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="keyGroup">Clave del grupo <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="keyGroup" name="keyGroup">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nameGroup">Nombre del grupo <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="nameGroup" name="nameGroup">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="descriptionGroup">Descripción <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="descriptionGroup" name="descriptionGroup">
                    </div>
                </div>
            </section>
            <section class="form-section">
                <header><h2>Periodo</h2><p>Fechas en las que el grupo toma clases.</p></header>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="startDate">Fecha de inicio <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="date" class="form-control" id="startDate" name="startDate">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="endDate">Fecha de término <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="date" class="form-control" id="endDate" name="endDate">
                    </div>
                </div>
            </section>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar grupo</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/groups/index.js"></script>
<script type="module" src="../js/groups/add.js"></script>
</body>
</html>
