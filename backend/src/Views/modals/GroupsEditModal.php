<?php
if (!isset($groupId)) {
    http_response_code(404);
    exit;
}
?>
<form id="updateGroup" data-group-id="<?= (int) $groupId ?>">
    <input type="hidden" id="idGroupDB" name="idGroupDB">
    <input type="hidden" id="idCarreerHidden" name="idCarreerHidden">
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="carreerNameGroupEdit">Carrera <span class="text-danger" aria-hidden="true">*</span></label>
            <select class="form-select" id="carreerNameGroupEdit" name="carreerNameGroupEdit">
                <option value="0">Selecciona una opción</option>
            </select>
            <label id="carreerNameGroupEdit-error" class="error text-bg-danger" for="carreerNameGroupEdit"></label>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="keyGroupEdit">Clave del grupo <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="text" class="form-control" id="keyGroupEdit" name="keyGroupEdit">
            <label id="keyGroupEdit-error" class="error text-bg-danger" for="keyGroupEdit"></label>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="nameGroupEdit">Nombre del grupo <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="text" class="form-control" id="nameGroupEdit" name="nameGroupEdit">
            <label id="nameGroupEdit-error" class="error text-bg-danger" for="nameGroupEdit"></label>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="startDateEdit">Fecha de inicio <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="date" class="form-control" id="startDateEdit" name="startDateEdit">
            <label id="startDateEdit-error" class="error text-bg-danger" for="startDateEdit"></label>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="endDateEdit">Fecha de término <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="date" class="form-control" id="endDateEdit" name="endDateEdit">
            <label id="endDateEdit-error" class="error text-bg-danger" for="endDateEdit"></label>
        </div>
        <div class="col-12">
            <label class="form-label" for="descriptionGroupEdit">Descripción <span class="text-danger" aria-hidden="true">*</span></label>
            <input type="text" class="form-control" id="descriptionGroupEdit" name="descriptionGroupEdit">
            <label id="descriptionGroupEdit-error" class="error text-bg-danger" for="descriptionGroupEdit"></label>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-primary" id="saveGroupChanges">Guardar cambios</button>
    </div>
</form>
