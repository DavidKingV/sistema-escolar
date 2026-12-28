<?php
if (!isset($studentId, $subjectId, $subjectName, $gradeId)) {
    http_response_code(404);
    exit;
}

$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<form id="addMakeOverGrade">
    <input type="hidden" name="studentId" value="<?= (int) $studentId ?>">
    <input type="hidden" name="subjectId" value="<?= (int) $subjectId ?>">
    <input type="hidden" name="subjectChildId" value="<?= $subjectChildId === null ? '' : (int) $subjectChildId ?>">
    <input type="hidden" name="gradeId" value="<?= (int) $gradeId ?>">
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="makeOverSubjectName">Materia</label>
            <input type="text" class="form-control" id="makeOverSubjectName" value="<?= $escape($subjectName) ?>" disabled>
        </div>
        <div class="col-12">
            <label class="form-label" for="makeOverSubjectChildName">Submateria</label>
            <input type="text" class="form-control" id="makeOverSubjectChildName" value="<?= $escape($subjectChildName ?? '') ?>" disabled>
        </div>
        <div class="col-4">
            <label class="form-label" for="continuosGrade">Continua</label>
            <input type="text" class="form-control" id="continuosGrade" name="continuosGrade" inputmode="decimal">
        </div>
        <div class="col-4">
            <label class="form-label" for="examGrade">Examen</label>
            <input type="text" class="form-control" id="examGrade" name="examGrade" inputmode="decimal">
        </div>
        <div class="col-4">
            <label class="form-label" for="finalGrade">Final</label>
            <input type="text" class="form-control" id="finalGrade" name="finalGrade" readonly>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar calificación</button>
    </div>
</form>
