<?php
if (!isset($studentId, $studentStatus)) {
    http_response_code(404);
    exit;
}
?>
<input type="hidden" id="studentId" name="studentId" value="<?= htmlspecialchars((string) $studentId, ENT_QUOTES, 'UTF-8') ?>">
<label class="form-label" for="studentStatus">Estatus académico</label>
<select class="form-select" id="studentStatus" name="studentStatus">
    <option value="0">Selecciona una opción</option>
    <?php foreach ([1 => 'Activo', 2 => 'Baja temporal', 3 => 'Inactivo', 4 => 'Egresado'] as $value => $label): ?>
        <option value="<?= $value ?>" <?= $studentStatus === $value ? 'selected' : '' ?>><?= $label ?></option>
    <?php endforeach; ?>
</select>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
    <button type="submit" id="updateStudentStatus" class="btn btn-primary">Actualizar estatus</button>
</div>
