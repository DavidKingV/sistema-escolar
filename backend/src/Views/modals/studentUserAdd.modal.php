<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="studentUserId" name="studentUserId">
<div class="row g-3">
    <div class="col-12">
        <label class="form-label" for="studentUserName">Nombre del alumno</label>
        <input type="text" class="form-control" id="studentUserName" name="studentUserName" readonly>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="studentUserAdd">Usuario</label>
        <input type="text" class="form-control" id="studentUserAdd" name="studentUserAdd" autocomplete="off">
        <label class="error text-bg-danger" id="studentUserAdd-error" for="studentUserAdd"></label>
        <label class="error text-bg-danger userError"></label>
        <label class="error text-bg-success userSuccess"></label>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="studentUserPass">Contraseña</label>
        <div class="password">
            <input type="password" class="form-control" id="studentUserPass" name="studentUserPass" autocomplete="new-password">
            <button type="button" class="toggle-btn" id="showPasswordToggle" aria-label="Mostrar u ocultar la contraseña"><i class="bi bi-eye"></i></button>
        </div>
    </div>
</div>
