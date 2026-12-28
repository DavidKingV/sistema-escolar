<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="idTeacherEdit" name="idTeacherEdit">
<fieldset>
    <legend>Datos personales</legend>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="teacherNameEdit">Nombre completo</label>
            <input type="text" class="form-control" id="teacherNameEdit" name="teacherNameEdit">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="teacherGenderEdit">Género</label>
            <select class="form-select" id="teacherGenderEdit" name="teacherGenderEdit">
                <option value="0">Selecciona una opción</option>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="teacherBirthdayEdit">Fecha de nacimiento</label>
            <input type="date" class="form-control" id="teacherBirthdayEdit" name="teacherBirthdayEdit">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="teacherStateEdit">Estado civil</label>
            <select class="form-select" id="teacherStateEdit" name="teacherStateEdit">
                <option value="0">Selecciona una opción</option>
                <option value="Solter@">Soltero/a</option>
                <option value="Casad@">Casado/a</option>
                <option value="Divorsiad@">Divorciado/a</option>
                <option value="Unión Libre">Unión Libre</option>
                <option value="Viud@">Viudo/a</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
    </div>
</fieldset>
<fieldset>
    <legend>Contacto</legend>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="teacherPhoneEdit">Teléfono</label>
            <input type="tel" class="form-control" id="teacherPhoneEdit" name="teacherPhoneEdit">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="teacherEmailEdit">Correo electrónico</label>
            <input type="email" class="form-control" id="teacherEmailEdit" name="teacherEmailEdit">
        </div>
    </div>
</fieldset>
