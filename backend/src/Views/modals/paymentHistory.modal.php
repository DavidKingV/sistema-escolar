<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="idStudentDB" name="idStudentDB">
<div class="table-panel">
    <table class="table table-hover w-100" id="paymentHistoryStudentTable">
        <thead>
            <tr>
                <th>Concepto</th>
                <th class="text-end">Monto</th>
                <th>Fecha de registro</th>
                <th>Método de pago</th>
                <th>Factura</th>
                <th>Estatus</th>
                <th class="text-end"><span class="visually-hidden">Acciones</span></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
