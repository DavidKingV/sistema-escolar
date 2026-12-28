<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Agregar alumno';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . '/../../backend/src/Views/head.php'; ?>
</head>
<body>
<?= $mainMenu ?>
<div id="content">
    <div class="container-fluid">
        <div class="page-title">
            <div><h1>Agregar alumno</h1><p>Los campos con * son obligatorios.</p></div>
        </div>
        <form class="card" id="addStudents">
            <section class="form-section">
                <header><h2>Datos escolares</h2><p>Números con los que se identifica al alumno en la escuela y ante la SEP.</p></header>
                <div class="row g-3">
                    <?php if (isset($_SESSION["adnanhussainturki/microsoft"]["accessToken"])): ?>
                        <div class="col-12">
                            <label class="form-label" for="microsoftUser">Cuenta de Microsoft <span class="text-danger" aria-hidden="true">*</span></label>
                            <select class="form-select" id="microsoftUser" name="microsoftUser" required>
                                <option value="0">Selecciona un usuario de Microsoft</option>
                            </select>
                        </div>
                        <div class="col-12" id="microsoftDiv" style="display: none;">
                            <div class="alert alert-success mb-0" role="status">
                                <strong>Cuenta encontrada</strong>
                                <input type="text" readonly class="form-control-plaintext p-0" id="microsoftId" name="microsoftId" aria-label="ID de Microsoft">
                                <input type="text" readonly class="form-control-plaintext p-0" id="microsoftEmail" name="microsoftEmail" aria-label="Correo de Microsoft">
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="col-md-6">
                        <label class="form-label" for="controlNumber">No. control interno <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="controlNumber" name="controlNumber" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="controlSepNumber">No. control SEP <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="controlSepNumber" name="controlSepNumber" required>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="noExtraData">
                            <label class="form-check-label" for="noExtraData">No se cuenta con todos los datos</label>
                        </div>
                    </div>
                </div>
            </section>
            <section class="form-section">
                <header><h2>Datos personales</h2><p>Escríbelos como aparecen en el acta de nacimiento.</p></header>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="studentName">Nombre completo <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="studentName" name="studentName" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="studentCurp">CURP <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="studentCurp" name="studentCurp" maxlength="18" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="studentBirthday">Fecha de nacimiento <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="date" class="form-control" id="studentBirthday" name="studentBirthday" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="studentGender">Género <span class="text-danger" aria-hidden="true">*</span></label>
                        <select class="form-select" id="studentGender" name="studentGender" required>
                            <option value="0">Selecciona una opción</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="studentState">Estado civil <span class="text-danger" aria-hidden="true">*</span></label>
                        <select class="form-select" id="studentState" name="studentState" required>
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
                        <label class="form-label" for="studentNation">Nacionalidad <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="studentNation" name="studentNation" required>
                    </div>
                </div>
            </section>
            <section class="form-section">
                <header><h2>Contacto</h2><p>Los recordatorios de pago se envían a este correo.</p></header>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="studentPhone">Teléfono <span class="text-danger" aria-hidden="true">*</span></label>
                        <div class="d-flex gap-2 align-items-start">
                            <select class="form-select" id="countryCode" name="countryCode" aria-label="Código de país" style="flex: 0 0 150px">
                                <option value="+52">México (+52)</option>
                                <option value="+54">Argentina (+54)</option>
                                <option value="+57">Colombia (+57)</option>
                                <option value="+1">Estados Unidos (+1)</option>
                                <option value="+1">Canadá (+1)</option>
                            </select>
                            <div class="flex-fill">
                                <input type="tel" class="form-control" id="studentPhone" name="studentPhone" inputmode="numeric" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="studentEmail">Correo electrónico <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="email" class="form-control" id="studentEmail" name="studentEmail" required>
                    </div>
                </div>
            </section>
            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">Limpiar</button>
                <button type="submit" class="btn btn-primary">Guardar alumno</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/students/index.js"></script>
</body>
</html>
