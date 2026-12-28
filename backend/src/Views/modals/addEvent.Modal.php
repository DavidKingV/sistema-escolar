<?php
if (!isset($date)) {
    http_response_code(404);
    exit;
}

$safeDate = htmlspecialchars((string) $date, ENT_QUOTES, 'UTF-8');
?>
<form id="addEvent">
    <input type="hidden" id="studentName" name="studentName">
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="student">Alumno <span class="text-danger" aria-hidden="true">*</span></label>
            <select class="form-select" id="student" name="student">
                <option value="0">Selecciona un alumno</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="date">Fecha <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="date" class="form-control" id="date" name="date" value="<?= $safeDate ?>" <?= $date !== '' ? 'readonly' : '' ?>>
        </div>
        <div class="col-6">
            <label class="form-label" for="start">Hora de ingreso <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="text" class="form-control" id="start" name="start" autocomplete="off">
        </div>
        <div class="col-6">
            <label class="form-label" for="end">Hora de salida <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="text" class="form-control" id="end" name="end" autocomplete="off">
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Agregar práctica</button>
    </div>
</form>
