<?php
if (!isset($studentId)) {
    http_response_code(404);
    exit;
}
?>
<form id="addHoursForm" data-student-id="<?= (int) $studentId ?>">
    <p id="studentNameH" class="fw-medium">Cargando...</p>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="date">Fecha <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="date" class="form-control" id="date" name="date" required>
        </div>
        <div class="col-6">
            <label class="form-label" for="start">Hora de entrada</label>
            <input type="text" class="form-control" id="start" name="start" autocomplete="off">
        </div>
        <div class="col-6">
            <label class="form-label" for="end">Hora de salida</label>
            <input type="text" class="form-control" id="end" name="end" autocomplete="off">
        </div>
        <div class="col-12">
            <label class="form-label" for="totalHours">Horas totales</label>
            <div class="input-group">
                <button type="button" id="btn_menos" data-ajuste="-30" class="btn btn-secondary" aria-label="Restar 30 minutos"><i class="bi bi-dash-lg"></i></button>
                <input type="text" class="form-control text-center num" id="totalHours" name="totalHours" readonly>
                <button type="button" id="btn_mas" data-ajuste="30" class="btn btn-secondary" aria-label="Sumar 30 minutos"><i class="bi bi-plus-lg"></i></button>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar horas</button>
    </div>
</form>
