<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Agregar materia';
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
            <div><h1>Agregar materia</h1><p>Los campos con * son obligatorios.</p></div>
        </div>
        <form class="card" id="addSubjects">
            <section class="form-section">
                <header><h2>Datos de la materia</h2><p>Después podrás asignarla a una carrera y agregarle submaterias.</p></header>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="subjectKey">Clave <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="subjectKey" name="subjectKey">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label" for="subjectName">Nombre de la materia <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="subjectName" name="subjectName">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="subjectDes">Comentarios</label>
                        <textarea class="form-control" id="subjectDes" name="subjectDes" rows="3"></textarea>
                    </div>
                </div>
            </section>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar materia</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/subjects/index.js"></script>
</body>
</html>
