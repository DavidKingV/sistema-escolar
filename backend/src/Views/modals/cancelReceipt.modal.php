<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<label for="cancelReason" class="form-label">Motivo de la cancelación <span class="text-danger" aria-hidden="true">*</span></label>
<textarea class="form-control" id="cancelReason" rows="3"></textarea>
<div class="text-danger small mt-1 d-none" id="cancelReasonError">El motivo es obligatorio.</div>
