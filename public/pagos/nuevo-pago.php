<?php
include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Registrar pago';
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
            <div><h1>Registrar pago</h1><p>Los campos con * son obligatorios.</p></div>
        </div>
        <div class="row g-3">
            <div class="col-xl-8">
                <form class="card h-100" id="paymentsForm">
                    <div class="card-header"><h2>Datos del pago</h2></div>
                    <div class="card-body">
                        <input type="hidden" id="paymentTotal" name="paymentTotal">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label" for="studentName">Alumno <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="studentName" name="studentName">
                                    <option value="0">Selecciona una opción</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="paymentDate">Fecha</label> <input class="form-check-input ms-2" type="checkbox" id="todayDate" name="todayDate" checked> <label class="text-muted fw-normal" for="todayDate">Hoy</label>
                                <input type="date" class="form-control" id="paymentDate" name="paymentDate">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="paymentConcept">Concepto <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="paymentConcept" name="paymentConcept" disabled>
                                    <option value="0">Selecciona una opción</option>
                                    <option value="Inscripción">Inscripción</option>
                                    <option value="Mensualidad">Mensualidad</option>
                                    <option value="Nivelación">Nivelación</option>
                                    <option value="Examen Extraordinario">Examen Extraordinario</option>
                                    <option value="Constancia de Estudios">Constancia de Estudios</option>
                                    <option value="Bordado">Bordado</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="paymentMonth">Mes <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="paymentMonth" name="paymentMonth" disabled>
                                    <option value="0">Selecciona una opción</option>
                                    <option value="Enero">Enero</option>
                                    <option value="Febrero">Febrero</option>
                                    <option value="Marzo">Marzo</option>
                                    <option value="Abril">Abril</option>
                                    <option value="Mayo">Mayo</option>
                                    <option value="Junio">Junio</option>
                                    <option value="Julio">Julio</option>
                                    <option value="Agosto">Agosto</option>
                                    <option value="Septiembre">Septiembre</option>
                                    <option value="Octubre">Octubre</option>
                                    <option value="Noviembre">Noviembre</option>
                                    <option value="Diciembre">Diciembre</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="paymentMethod">Método de pago <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="paymentMethod" name="paymentMethod">
                                    <option value="0">Selecciona una opción</option>
                                    <option value="01">Efectivo</option>
                                    <option value="03">Transferencia bancaria</option>
                                    <option value="04">Tarjeta de crédito</option>
                                    <option value="28">Tarjeta de débito</option>
                                </select>
                            </div>
                            <div class="col-12" id="careerDiv" hidden>
                                <label class="form-label" for="careerName">Carrera</label>
                                <input type="text" class="form-control" id="careerName" name="careerName" readonly>
                            </div>
                            <div class="col-md-6" id="subjectConceptDiv" hidden>
                                <label class="form-label" for="subjectConcept">Materia del examen <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="subjectConcept" name="subjectConcept">
                                    <option value="0">Asignatura</option>
                                </select>
                            </div>
                            <div class="col-md-6" id="childSubjectDiv" hidden>
                                <label class="form-label" for="childSubjectName">Submateria</label>
                                <select class="form-select" id="childSubjectName" name="childSubjectName">
                                    <option value="0">Submateria</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="paymentPrice">Monto <span class="text-danger" aria-hidden="true">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="text" class="form-control" id="paymentPrice" name="paymentPrice" inputmode="decimal">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="paymentExtra">Recargo</label> <input class="form-check-input ms-2" type="checkbox" id="paymentExtraCkeck" name="paymentExtraCkeck" checked> <label class="text-muted fw-normal" for="paymentExtraCkeck">Sin recargo</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="text" class="form-control" id="paymentExtra" name="paymentExtra" inputmode="decimal">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="paymentInvoice">Comprobante <span class="text-danger" aria-hidden="true">*</span></label>
                                <select class="form-select" id="paymentInvoice" name="paymentInvoice">
                                    <option value=" ">Selecciona una opción</option>
                                    <option value="0" data-id="0">Recibo simple</option>
                                    <option value="1" data-id="1">Factura</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="paymentComments">Comentarios</label>
                                <textarea class="form-control" id="paymentComments" name="paymentComments" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-xl-4 d-flex flex-column gap-3">
                <div class="card">
                    <div class="card-header"><h2>Resumen</h2></div>
                    <div class="card-body">
                        <dl class="kv" id="paymentSummary"></dl>
                        <div class="form-check mt-4 mb-3">
                            <input class="form-check-input" type="checkbox" id="toEmail" name="toEmail" form="paymentsForm" checked>
                            <label class="form-check-label" for="toEmail">Enviar comprobante por correo</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" form="paymentsForm">Registrar pago</button>
                    </div>
                </div>
                <div class="card flex-fill" id="paymentDaysCard">
                    <div class="card-header"><h2>Acuerdo de pago</h2></div>
                    <div class="card-body">
                        <div id="paymentDaysPlaceholder" class="text-muted">Selecciona un alumno para ver su acuerdo.</div>
                        <form id="studentPaymentDate">
                            <input type="hidden" id="studentId" name="studentId">
                            <div id="paymentDaysContent" class="d-none">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="form-label" for="paymentDay">Día de cada mes</label>
                                        <input type="number" class="form-control" id="paymentDay" name="paymentDay" min="1" max="31">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label" for="paymentAmountDay">Monto</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" class="form-control" id="paymentAmountDay" name="paymentAmountDay" min="0" step="0.01">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="paymentConceptDay">Concepto</label>
                                        <select class="form-select" id="paymentConceptDay" name="paymentConceptDay">
                                            <option value="0">Selecciona un concepto</option>
                                            <option value="Mensualidad">Mensualidad</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <button type="button" class="btn btn-secondary btn-sm" id="savePaymentDays">Definir acuerdo</button>
                                    <button type="button" class="btn btn-secondary btn-sm" id="updatePaymentDays">Actualizar acuerdo</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-panel mt-3">
            <header><h2>Historial de pagos</h2></header>
            <p id="paymentHistoryPlaceholder" class="text-muted px-4 pt-2 pb-4 mb-0">Selecciona un alumno para ver sus pagos.</p>
            <table class="table table-hover w-100 d-none" id="paymentHistoryTable">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th class="d-none d-sm-table-cell">Fecha de registro</th>
                        <th class="d-none d-md-table-cell">Método de pago</th>
                        <th>Estatus</th>
                        <th class="text-end">Monto</th>
                        <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/payments/index.js"></script>
</body>
</html>
