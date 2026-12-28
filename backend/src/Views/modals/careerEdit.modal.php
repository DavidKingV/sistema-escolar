<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="idCarreerDB" name="idCarreerDB">
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="careerNameEdit">Nombre de la carrera</label>
        <select class="form-select" id="careerNameEdit" name="careerNameEdit">
            <option value="0">Selecciona una opción</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="carreerAreaEdit">Área</label>
        <input type="text" class="form-control" id="carreerAreaEdit" name="carreerAreaEdit">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="careerSubareaEdit">Subárea</label>
        <input type="text" class="form-control" id="careerSubareaEdit" name="careerSubareaEdit">
    </div>
    <div class="col-12">
        <label class="form-label" for="careerComentsEdit">Comentarios</label>
        <input type="text" class="form-control" id="careerComentsEdit" name="careerComentsEdit">
    </div>
</div>
