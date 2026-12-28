<?php
use Vendor\Schoolarsystem\PermissionHelper;

include_once __DIR__ . '/../backend/src/Views/mainMenu.php';

$pageTitle = 'Inicio';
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
            <div><h1>Inicio</h1><p id="todayLine"></p></div>
            <div class="actions">
                <a href="alumnos/altas.php" class="btn btn-secondary"><i class="bi bi-person-plus"></i> Agregar alumno</a>
                <?php if (PermissionHelper::canAccess(['add_payments'], $userPerms, $isAdmin)): ?>
                    <a href="pagos/nuevo-pago.php" class="btn btn-primary"><i class="bi bi-cash-coin"></i> Registrar pago</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="stats" id="stats" aria-live="polite">
            <div><div class="stat-label">Alumnos</div><div class="stat-value" id="statStudents">–</div><div class="stat-note" id="noteStudents">&nbsp;</div></div>
            <div><div class="stat-label">Profesores</div><div class="stat-value" id="statTeachers">–</div><div class="stat-note" id="noteTeachers">&nbsp;</div></div>
            <div><div class="stat-label">Clases este mes</div><div class="stat-value" id="statClasses">–</div><div class="stat-note" id="noteClasses">&nbsp;</div></div>
            <div><div class="stat-label">Eventos hoy</div><div class="stat-value" id="statToday">–</div><div class="stat-note" id="noteToday">&nbsp;</div></div>
        </div>
        <div class="row g-3">
            <div class="col-xl-8">
                <div class="card h-100">
                    <div class="card-header"><h2>Calendario escolar</h2></div>
                    <div class="card-body"><div id="calendar"></div></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card h-100">
                    <div class="card-header"><h2>Próximos eventos</h2></div>
                    <div class="card-body pt-2 pb-2"><ul class="agenda" id="agenda"></ul></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../backend/src/Views/scripts.php'; ?>
<script src="js/global/fullcalendar/dist/index.global.min.js"></script>
<script type="module" src="js/dashboard.js"></script>
</body>
</html>
