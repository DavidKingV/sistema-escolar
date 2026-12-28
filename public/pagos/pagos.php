<?php
use Vendor\Schoolarsystem\PermissionHelper;

include_once __DIR__ . '/../../backend/src/Views/mainMenu.php';

$pageTitle = 'Pagos por alumno';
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
            <div><h1>Pagos por alumno</h1></div>
            <div class="actions">
                <?php if (PermissionHelper::canAccess(['add_payments'], $userPerms, $isAdmin)): ?>
                    <a href="nuevo-pago.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Registrar pago</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="table-panel">
            <table class="table table-hover w-100" id="studentPaymentTable">
                <thead>
                    <tr>
                        <th>Alumno</th>
                        <th class="d-none d-sm-table-cell">Grupo</th>
                        <th class="text-end"><span class="visually-hidden">Acciones</span></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="studentPaymentsModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="studentPaymentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="studentPaymentsModalLabel">Historial de pagos</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <?= \Vendor\Schoolarsystem\Core\View::modal('paymentHistory.modal.php') ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="studentPaymentEditModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="studentPaymentEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down modal-lg">
        <form class="modal-content" id="updatePaymentStudent">
            <div class="modal-header">
                <h2 class="modal-title" id="studentPaymentEditModalLabel">Editar pago</h2>
                <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <?= \Vendor\Schoolarsystem\Core\View::modal('paymentEdit.modal.php') ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary text-danger me-auto" id="cancelReceipt">Cancelar recibo</button>
                <button type="button" class="btn btn-secondary close" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-primary" id="savePaymentChanges">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="cancelReceiptModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="cancelReceiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="cancelReceiptModalLabel">Cancelar recibo</h2>
            </div>
            <div class="modal-body">
                <?= \Vendor\Schoolarsystem\Core\View::modal('cancelReceipt.modal.php') ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelReasonBack">Volver</button>
                <button type="button" class="btn btn-danger" id="confirmCancelReceipt">Cancelar recibo</button>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../backend/src/Views/scripts.php'; ?>
<script type="module" src="../js/students/index.js"></script>
<script type="module" src="../js/payments/index.js"></script>
</body>
</html>
