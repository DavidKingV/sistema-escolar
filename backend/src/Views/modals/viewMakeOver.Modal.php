<?php
if (!isset($makeOverId)) {
    http_response_code(404);
    exit;
}
?>
<div id="makeOverDetails" data-make-over-id="<?= (int) $makeOverId ?>">
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="viewMakeOverSubjectName">Materia</label>
            <input type="text" class="form-control" id="viewMakeOverSubjectName" disabled>
        </div>
        <div class="col-12">
            <label class="form-label" for="viewMakeOverSubjectChildName">Submateria</label>
            <input type="text" class="form-control" id="viewMakeOverSubjectChildName" disabled>
        </div>
        <div class="col-4">
            <label class="form-label" for="viewMakeOverContinuosGrade">Continua</label>
            <input type="text" class="form-control" id="viewMakeOverContinuosGrade" disabled>
        </div>
        <div class="col-4">
            <label class="form-label" for="viewMakeOverExamGrade">Examen</label>
            <input type="text" class="form-control" id="viewMakeOverExamGrade" disabled>
        </div>
        <div class="col-4">
            <label class="form-label" for="viewMakeOverFinalGrade">Final</label>
            <input type="text" class="form-control" id="viewMakeOverFinalGrade" disabled>
        </div>
    </div>
</div>
