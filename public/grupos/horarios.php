<?php
use Vendor\Schoolarsystem\PermissionHelper;

include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

if (!PermissionHelper::canAccess('manage_groups', $userPerms, $isAdmin)) {
    header('Location: ../dashboard.php');
    exit();
}

$pageTitle = 'Horarios';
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
            <div><h1>Horarios</h1></div>
            <div class="actions">
                <a href="../grupos.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver a grupos</a>
            </div>
        </div>
        <form class="card mb-3" id="formAddSchedule">
            <div class="card-header"><h2>Agregar clase</h2></div>
            <div class="card-body">
                <input type="hidden" id="groupId" name="groupId" value="<?= htmlspecialchars((string) ($_GET['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="title">Título <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="date">Fecha <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="inputStart">Hora de inicio <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="time" class="form-control" id="inputStart" name="inputStart" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="inputEnd">Hora de fin <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="time" class="form-control" id="inputEnd" name="inputEnd" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="description">Descripción <span class="text-danger" aria-hidden="true">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4">Agregar clase</button>
            </div>
        </form>
        <div class="table-panel">
            <header><h2>Clases programadas</h2></header>
            <table class="table table-hover w-100" id="schedulesTable">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Fecha</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th class="d-none d-md-table-cell">Descripción</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/groupsSchedules.js"></script>
</body>
</html>
