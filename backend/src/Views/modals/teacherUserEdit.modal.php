<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="teacherUserIdEdit" name="teacherUserIdEdit">
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="teacherUserNameEdit">Nombre del profesor</label>
        <input type="text" class="form-control" id="teacherUserNameEdit" name="teacherUserNameEdit" readonly>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="teacherUserAddEdit">Usuario</label>
        <div class="input-group">
            <input type="text" class="form-control" id="teacherUserAddEdit" name="teacherUserAddEdit" autocomplete="off" readonly>
            <button class="btn btn-secondary" type="button" id="editUserNameteacher" aria-label="Cambiar usuario"><i class="bi bi-pencil"></i></button>
        </div>
        <label class="error text-bg-danger" id="teacherUserAddEdit-error" for="teacherUserAddEdit"></label>
        <label class="error text-bg-danger userError"></label>
        <label class="error text-bg-success userSuccess"></label>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="teacherUserPassEdit">Contraseña</label>
        <div class="password">
            <input type="password" class="form-control" id="teacherUserPassEdit" name="teacherUserPassEdit" autocomplete="new-password">
            <button type="button" class="toggle-btn" id="showPasswordToggleEdit" aria-label="Mostrar u ocultar la contraseña"><i class="bi bi-eye"></i></button>
        </div>
    </div>
</div>
