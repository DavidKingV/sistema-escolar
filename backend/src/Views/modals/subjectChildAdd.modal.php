<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="idMainSubject" name="idMainSubject">
<input type="hidden" id="carrerId" name="carrerId">
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="subjectManinName">Materia principal</label>
        <input type="text" class="form-control" id="subjectManinName" name="subjectManinName" readonly>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="subjectChildKey">Clave</label>
        <input type="text" class="form-control" id="subjectChildKey" name="subjectChildKey">
    </div>
    <div class="col-md-8">
        <label class="form-label" for="subjectChildName">Nombre de la submateria</label>
        <input type="text" class="form-control" id="subjectChildName" name="subjectChildName">
    </div>
    <div class="col-12">
        <label class="form-label" for="descriptionChildSubject">Descripción</label>
        <input type="text" class="form-control" id="descriptionChildSubject" name="descriptionChildSubject">
    </div>
</div>
