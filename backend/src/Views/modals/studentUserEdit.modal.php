<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="studentUserIdEdit" name="studentUserIdEdit">
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="studentUserNameEdit">Nombre del alumno</label>
        <input type="text" class="form-control" id="studentUserNameEdit" name="studentUserNameEdit" readonly>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="studentUserAddEdit">Usuario</label>
        <div class="input-group">
            <input type="text" class="form-control" id="studentUserAddEdit" name="studentUserAddEdit" autocomplete="off" readonly>
            <button class="btn btn-secondary" type="button" id="editUserNameStudent" aria-label="Cambiar usuario"><i class="bi bi-pencil"></i></button>
        </div>
        <label class="error text-bg-danger" id="studentUserAddEdit-error" for="studentUserAddEdit"></label>
        <label class="error text-bg-danger userError"></label>
        <label class="error text-bg-success userSuccess"></label>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="studentUserPassEdit">Contraseña</label>
        <div class="password">
            <input type="password" class="form-control" id="studentUserPassEdit" name="studentUserPassEdit" autocomplete="new-password">
            <button type="button" class="toggle-btn" id="showPasswordToggleEdit" aria-label="Mostrar u ocultar la contraseña"><i class="bi bi-eye"></i></button>
        </div>
    </div>
</div>
