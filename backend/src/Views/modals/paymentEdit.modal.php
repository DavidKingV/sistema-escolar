<?php if (($__modalView ?? false) !== true) { http_response_code(404); exit; } ?>
<input type="hidden" id="idPayment" name="idPayment">
<dl class="facts mb-4">
    <div><dt>Concepto</dt><dd id="paymentConcept"></dd></div>
    <div><dt>Comprobante</dt><dd id="paymentInvoice"></dd></div>
</dl>
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label" for="paymentPrice">Monto</label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="text" class="form-control" id="paymentPrice" name="paymentPrice" inputmode="decimal">
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="paymentExtra">Recargo</label><input class="form-check-input ms-2" type="checkbox" id="paymentExtraCkeck" name="paymentExtraCkeck" checked aria-label="Sin recargo"> <label class="text-muted fw-normal" for="paymentExtraCkeck">Sin recargo</label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="text" class="form-control" id="paymentExtra" name="paymentExtra" inputmode="decimal">
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="paymentTotal">Total</label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input type="text" class="form-control" id="paymentTotal" name="paymentTotal" readonly>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label" for="paymentMethod">Método de pago</label>
        <select class="form-select" id="paymentMethod" name="paymentMethod">
            <option value="0">Selecciona una opción</option>
            <option value="1">Efectivo</option>
            <option value="3">Transferencia bancaria</option>
            <option value="4">Tarjeta de crédito</option>
            <option value="28">Tarjeta de débito</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label" for="paymentComments">Comentarios</label>
        <textarea class="form-control" id="paymentComments" name="paymentComments" rows="3"></textarea>
    </div>
</div>
