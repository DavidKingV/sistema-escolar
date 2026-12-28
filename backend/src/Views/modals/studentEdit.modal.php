<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="idStudentDB" name="idStudentDB">
<fieldset>
    <legend>Datos escolares</legend>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="controlNumber">No. control interno</label>
            <input type="text" class="form-control" id="controlNumber" name="controlNumber">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="controlSepNumber">No. control SEP</label>
            <input type="text" class="form-control" id="controlSepNumber" name="controlSepNumber">
        </div>
    </div>
</fieldset>
<fieldset>
    <legend>Datos personales</legend>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="studentName">Nombre completo</label>
            <input type="text" class="form-control" id="studentName" name="studentName">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="studentCurp">CURP</label>
            <input type="text" class="form-control" id="studentCurp" name="studentCurp" maxlength="18">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="studentBirthday">Fecha de nacimiento</label>
            <input type="date" class="form-control" id="studentBirthday" name="studentBirthday">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="studentGender">Género</label>
            <select class="form-select" id="studentGender" name="studentGender">
                <option value="0">Selecciona una opción</option>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="studentState">Estado civil</label>
            <select class="form-select" id="studentState" name="studentState">
                <option value="0">Selecciona una opción</option>
                <option value="Solter@">Soltero/a</option>
                <option value="Casad@">Casado/a</option>
                <option value="Divorsiad@">Divorciado/a</option>
                <option value="Unión Libre">Unión Libre</option>
                <option value="Viud@">Viudo/a</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="studentNation">Nacionalidad</label>
            <input type="text" class="form-control" id="studentNation" name="studentNation">
        </div>
    </div>
</fieldset>
<fieldset>
    <legend>Contacto</legend>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="studentPhone">Teléfono</label>
            <input type="tel" class="form-control" id="studentPhone" name="studentPhone">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="studentEmail">Correo electrónico</label>
            <input type="email" class="form-control" id="studentEmail" name="studentEmail">
        </div>
    </div>
</fieldset>
