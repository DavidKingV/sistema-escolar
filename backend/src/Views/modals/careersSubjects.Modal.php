<?php
if (!isset($careerId)) {
    http_response_code(404);
    exit;
}
?>
<div id="careerSubjectsContent" data-career-id="<?= (int) $careerId ?>">
    <ul class="nav nav-tabs" id="careerSubjectsTabs" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#add_subject_tab" type="button" role="tab" aria-controls="add_subject_tab" aria-selected="true">Agregar materia</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#view_subjects_tab" type="button" role="tab" aria-controls="view_subjects_tab" aria-selected="false">Materias de la carrera</button></li>
    </ul>
    <div class="tab-content pt-4" id="careerSubjectsTabContent">
        <div class="tab-pane fade show active" id="add_subject_tab" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
            <form id="addSubjectCareer">
                <input type="hidden" id="carreerId" name="careerId" value="<?= (int) $careerId ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="subjectName">Materia <span class="text-danger" aria-hidden="true">*</span></label>
                        <select class="form-select subjectName" id="subjectName" name="subjectName">
                            <option value="0">Selecciona una materia</option>
                        </select>
                    </div>
                    <div class="col-md-6" id="childSubjectDiv">
                        <label class="form-label" for="childSubjectName">Submateria</label>
                        <select class="form-select childSubjectName" id="childSubjectName" name="childSubjectName" disabled>
                            <option value="">Selecciona una submateria</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4">Agregar materia</button>
            </form>
        </div>
        <div class="tab-pane fade" id="view_subjects_tab" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
            <div class="table-panel">
                <table class="table table-hover w-100" id="subjectsListTable">
                    <thead>
                        <tr>
                            <th>Clave</th>
                            <th>Nombre</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
