<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Agregar carrera';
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
            <div><h1>Agregar carrera</h1><p>Los campos con * son obligatorios.</p></div>
        </div>
        <form class="card" id="addCarreers">
            <section class="form-section">
                <header><h2>Datos de la carrera</h2><p>El área y la subárea ayudan a ordenar la oferta académica.</p></header>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="careerName">Nombre de la carrera <span class="text-danger" aria-hidden="true">*</span></label>
                        <select class="form-select" id="careerName" name="careerName">
                            <option value="0">Selecciona una opción</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="careerArea">Área <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="careerArea" name="careerArea">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="careerSubarea">Subárea <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" class="form-control" id="careerSubarea" name="careerSubarea">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="careerDes">Comentarios <span class="text-danger" aria-hidden="true">*</span></label>
                        <textarea class="form-control" id="careerDes" name="careerDes" rows="3"></textarea>
                    </div>
                </div>
            </section>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar carrera</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/carreers/index.js"></script>
</body>
</html>
