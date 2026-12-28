<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<p>Selecciona el grupo correcto para <strong id="duplicateStudentName"></strong>. Se quitará de los demás grupos de carrera.</p>
<div id="duplicateGroupsList"></div>
<div class="alert alert-warning mt-3 mb-0" role="alert">Los cursos y diplomados del alumno no cambian.</div>
