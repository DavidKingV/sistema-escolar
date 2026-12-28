<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="idMainSubjectInfo" name="idMainSubjectInfo">
<input type="hidden" id="idChildSubjectInfo" name="idChildSubjectInfo">
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="subjectChildNameInfo">Nombre de la submateria</label>
        <input type="text" class="form-control" id="subjectChildNameInfo" name="subjectChildNameInfo">
    </div>
    <div class="col-12">
        <label class="form-label" for="descriptionChildSubjectInfo">Descripción</label>
        <input type="text" class="form-control" id="descriptionChildSubjectInfo" name="descriptionChildSubjectInfo">
    </div>
</div>
