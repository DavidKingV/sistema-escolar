<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Calificaciones';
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
            <div><h1>Calificaciones</h1><p id="placeholder"></p></div>
            <div class="actions">
                <a href="../alumnos.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver a alumnos</a>
            </div>
        </div>
        <form class="card mb-3" id="addStudentGrade">
            <div class="card-header"><h2>Agregar calificación</h2></div>
            <div class="card-body" id="addGradesTable">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="subject">Materia</label>
                        <select class="form-select subjectName" id="subject" name="subject">
                            <option value="0">Selecciona una materia</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="subjectChild">Submateria</label>
                        <select class="form-select subjectChildName" id="subjectChild" name="subjectChild">
                            <option value="0">Selecciona una submateria</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="gradeCont">Calificación continua</label>
                        <input type="text" class="form-control" id="gradeCont" name="gradeCont" inputmode="decimal">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="gradetest">Calificación de examen</label>
                        <input type="text" class="form-control" id="gradetest" name="gradetest" inputmode="decimal">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="gradefinal">Calificación final</label>
                        <input type="text" class="form-control" id="gradefinal" name="gradefinal" inputmode="decimal">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4">Agregar calificación</button>
            </div>
        </form>
        <div class="table-panel">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation"><button class="nav-link active" id="studentsListGrades" data-bs-toggle="tab" data-bs-target="#studentGradesTable" type="button" role="tab" aria-controls="studentGradesTable" aria-selected="true">Calificaciones</button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="studentDetails" data-bs-toggle="tab" data-bs-target="#studentGroupDetails" type="button" role="tab" aria-controls="studentGroupDetails" aria-selected="false">Grupo</button></li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="studentGradesTable" role="tabpanel" aria-labelledby="studentsListGrades" tabindex="0">
                    <table class="table table-hover w-100" id="gradesStudentTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Materia</th>
                                <th class="text-end">Continua</th>
                                <th class="text-end">Examen</th>
                                <th class="text-end">Final</th>
                                <th>Extraordinario</th>
                                <th>Última actualización</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                <div class="tab-pane fade" id="studentGroupDetails" role="tabpanel" aria-labelledby="studentDetails" tabindex="0">
                    <div class="p-4" id="alertDisplay">
                        <form id="studentGroupDetailsForm">
                            <div>
                                <label class="form-label" for="studentIdGroup">Grupo del alumno</label>
                                <select class="form-select" id="studentIdGroup" name="studentIdGroup">

                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Asignar grupo</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="makeOverExamModal" tabindex="-1" aria-labelledby="makeOverExamModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="makeOverExamModalLabel"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="makeOverExamModalBody"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="makeOverViewModal" tabindex="-1" aria-labelledby="makeOverViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="makeOverViewModalLabel"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="makeOverViewModalBody"></div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/students/notes.js"></script>
<script type="module" src="../js/notes.js"></script>
</body>
</html>
