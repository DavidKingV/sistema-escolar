<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<form id="toMicrosoftStudentUser">
    <input type="hidden" id="studentUserIdMicrosoft" name="studentUserIdMicrosoft">
    <div>
        <label class="form-label" for="studentUserNameMicrosoft">Nombre del alumno</label>
        <div class="input-group">
            <input type="text" class="form-control" id="studentUserNameMicrosoft" name="studentUserNameMicrosoft">
            <button class="btn btn-secondary" type="button" id="findMicrosoftUser" aria-label="Buscar cuenta"><i class="bi bi-search"></i></button>
        </div>
    </div>
</form>
<div class="mt-3" id="microsoftUserSearchResults"></div>
