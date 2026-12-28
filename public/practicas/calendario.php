<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Calendario de prácticas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . '/../../backend/src/Views/head.php'; ?>
    <link href="https://cdn.jsdelivr.net/npm/timepicker@1.14.1/jquery.timepicker.min.css" rel="stylesheet">
</head>
<body>
<?= $mainMenu ?>
<div id="content">
    <div class="container-fluid">
        <div class="page-title">
            <div><h1>Calendario de prácticas</h1><p>Toca un día para agendar una práctica, o una práctica para confirmar sus horas.</p></div>
            <div class="actions">
                <button type="button" class="btn btn-primary" id="openAddEvent"><i class="bi bi-plus-lg"></i> Agregar práctica</button>
            </div>
        </div>
        <div class="card">
            <div class="card-body"><div id="calendar"></div></div>
        </div>
    </div>
</div>

<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="addEventModalLabel">Agregar práctica</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="addEventModalBody"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="eventDetails" tabindex="-1" aria-labelledby="eventDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="eventDetailsLabel"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="eventDetailsBody"></div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script src="../js/global/fullcalendar/dist/index.global.min.js"></script>
<script src="../js/global/fullcalendar/packages/google-calendar/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/timepicker@1.14.1/jquery.timepicker.min.js"></script>
<script src="../js/global/moment.js"></script>
<script type="module" src="../js/calendar.js"></script>
</body>
</html>
