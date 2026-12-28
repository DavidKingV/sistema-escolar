<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Agregar profesor';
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
            <div><h1>Agregar profesor</h1><p>Los campos con * son obligatorios.</p></div>
        </div>
        <form class="card" id="addTeachers">
            <section class="form-section">
                <header><h2>Datos personales</h2><p>Escríbelos como aparecen en su identificación.</p></header>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="teacherName">Nombre completo <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="teacherName" name="teacherName">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="teacherGender">Género <span class="text-danger" aria-hidden="true">*</span></label>
                        <select class="form-select" id="teacherGender" name="teacherGender">
                            <option value="0">Selecciona una opción</option>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="teacherBirthday">Fecha de nacimiento <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="date" class="form-control" id="teacherBirthday" name="teacherBirthday">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="teacherState">Estado civil <span class="text-danger" aria-hidden="true">*</span></label>
                        <select class="form-select" id="teacherState" name="teacherState">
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
            </section>
            <section class="form-section">
                <header><h2>Contacto</h2><p>Medios para localizar al profesor.</p></header>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="teacherPhone">Teléfono <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="tel" class="form-control" id="teacherPhone" name="teacherPhone">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="teacherEmail">Correo electrónico <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="email" class="form-control" id="teacherEmail" name="teacherEmail">
                    </div>
                </div>
            </section>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar profesor</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/teachers/index.js"></script>
</body>
</html>
