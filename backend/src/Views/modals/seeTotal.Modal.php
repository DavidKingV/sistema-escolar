<?php
if (!isset($studentId, $totalHours)) {
    http_response_code(404);
    exit;
}
?>
<div id="studentHoursContent" data-student-id="<?= (int) $studentId ?>">
    <p>Total de horas prácticas: <strong class="fw-medium"><?= htmlspecialchars((string) $totalHours, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <div class="table-panel">
        <table class="table table-hover w-100" id="studentHoursDataTable">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th class="text-end">Horas del día</th>
                    <th>Estatus</th>
                    <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
