<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<div>
    <label class="form-label" for="studentAmount">Costo de la mensualidad</label>
    <div class="input-group">
        <span class="input-group-text">$</span>
        <input type="text" class="form-control" id="studentAmount" name="studentAmount">
    </div>
    <label id="studentAmount-error" class="error text-bg-danger" for="studentAmount"></label>
</div>
