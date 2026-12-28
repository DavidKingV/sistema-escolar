<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="teacherUserId" name="teacherUserId">
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="teacherUserName">Nombre del profesor</label>
        <input type="text" class="form-control" id="teacherUserName" name="teacherUserName" readonly>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="teacherUserAdd">Usuario</label>
        <input type="text" class="form-control" id="teacherUserAdd" name="teacherUserAdd" autocomplete="off">
        <label class="error text-bg-danger" id="teacherUserAdd-error" for="teacherUserAdd"></label>
        <label class="error text-bg-danger userError"></label>
        <label class="error text-bg-success userSuccess"></label>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="teacherUserPass">Contraseña</label>
        <div class="password">
            <input type="password" class="form-control" id="teacherUserPass" name="teacherUserPass" autocomplete="new-password">
            <button type="button" class="toggle-btn" id="showPasswordToggle" aria-label="Mostrar u ocultar la contraseña"><i class="bi bi-eye"></i></button>
        </div>
    </div>
</div>
