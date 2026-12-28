<?php
if (!isset($eventId)) {
    http_response_code(404);
    exit;
}
?>
<form id="confirmEventForm" data-event-id="<?= htmlspecialchars((string) $eventId, ENT_QUOTES, 'UTF-8') ?>">
    <div class="row g-3">
        <div class="col-6">
            <label class="form-label" for="startDetails">Hora de ingreso</label>
            <p class="placeholder-glow mb-0" id="startPlaceholder"><span class="placeholder col-12"></span></p>
            <input type="text" class="form-control d-none" id="startDetails" name="startDetails">
        </div>
        <div class="col-6">
            <label class="form-label" for="endDetails">Hora de salida</label>
            <p class="placeholder-glow mb-0" id="endPlaceholder"><span class="placeholder col-12"></span></p>
            <input type="text" class="form-control d-none" id="endDetails" name="endDetails">
        </div>
        <div class="col-12">
            <label class="form-label" for="totalHours">Horas totales</label>
            <div class="input-group">
                <button type="button" id="btn_menos" data-fix="-30" class="btn btn-secondary" aria-label="Restar 30 minutos"><i class="bi bi-dash-lg"></i></button>
                <input type="text" class="form-control text-center num" id="totalHours" name="totalHours" readonly>
                <button type="button" id="btn_mas" data-fix="30" class="btn btn-secondary" aria-label="Sumar 30 minutos"><i class="bi bi-plus-lg"></i></button>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" id="deleteEvent" class="btn btn-secondary text-danger me-auto">Borrar cita</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" id="confirmHours" class="btn btn-primary">Confirmar horas</button>
    </div>
</form>
