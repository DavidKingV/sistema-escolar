<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="idSubjectDB" name="idSubjectDB">
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="subjectKeyEdit">Clave</label>
        <input type="text" class="form-control" id="subjectKeyEdit" name="subjectKeyEdit">
    </div>
    <div class="col-md-8">
        <label class="form-label" for="subjectNameEdit">Nombre de la materia</label>
        <input type="text" class="form-control" id="subjectNameEdit" name="subjectNameEdit">
    </div>
    <div class="col-12">
        <label class="form-label" for="descriptionSubjectEdit">Descripción</label>
        <input type="text" class="form-control" id="descriptionSubjectEdit" name="descriptionSubjectEdit">
    </div>
</div>
