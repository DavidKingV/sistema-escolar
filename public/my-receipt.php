<?php
require __DIR__ . '/../backend/vendor/autoload.php';

use Vendor\Schoolarsystem\Core\View;
use Vendor\Schoolarsystem\DBConnection;
use Vendor\Schoolarsystem\Models\PaymentsModel;
use Vendor\Schoolarsystem\Helpers\NumbersToLetters;

$payments = new PaymentsModel(new DBConnection());
$toLetters = new NumbersToLetters();

// Mapeo de métodos de pago
$paymentMethodLabels = [
  1 => 'Efectivo',
  3 => 'Transferencia bancaria',
  4 => 'Tarjeta de crédito',
  28 => 'Tarjeta de débito',
];

$paymentInvoiceLabels = [
  0 => 'Recibo',
  1 => 'Factura',
];

// Validar y sanitizar el parámetro 'id'
$receiptId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$receiptId) {
  die("ID de recibo inválido");
}

header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

$result = $payments->getReceiptDetailsData($receiptId);

// Los enlaces nuevos llevan token; los de correos anteriores piden la contraseña del recibo.
$token = filter_input(INPUT_GET, 'token') ?: '';

$authorized = hash_equals(PaymentsModel::receiptToken($receiptId), $token);

$typedPassword = trim(filter_input(INPUT_POST, 'password') ?: '');

if (!$authorized && $typedPassword !== '') {
  $receiptPassword = (string) ($result['data'][0]['password'] ?? '');
  $authorized = $receiptPassword !== '' && hash_equals($receiptPassword, $typedPassword);
}

if (!$authorized) {
  http_response_code(403);
  exit(View::render(__DIR__ . '/../backend/src/Views/receiptAccess.php', [
    'receiptId' => $receiptId,
    'error' => $typedPassword !== '',
  ]));
}

if (!$result['success']) {
  die("No se encontraron datos para el recibo.");
}

$rows = $result['data'];

// Verificar que se haya obtenido al menos un registro
if (empty($rows)) {
  die("El recibo no tiene datos de detalles.");
}

// Usar la primera fila para datos generales (si estos se encuentran en cada registro)
$headerData = $rows[0];

// Preparar formatos y datos extra
$formattedTotal = "$" . number_format($headerData['total'], 2);
$letterTotal = $toLetters->convertirEurosEnLetras($headerData['total']);
$formattedDate = date("d-m-Y", strtotime($headerData['payment_date']));

// FIX: mapear el entero a una etiqueta legible
$paymentMethodId = (int) ($headerData['payment_method'] ?? 0);
$paymentMethodLabel = $paymentMethodLabels[$paymentMethodId] ?? "Método #$paymentMethodId";

$paymentInvoiceId = (int) ($headerData['invoice'] ?? 0);
$paymentInvoiceLabel = $paymentInvoiceLabels[$paymentInvoiceId] ?? "Tipo #$paymentInvoiceId";

// Armar la plantilla HTML del PDF
$pdf = '<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <title>Recibo UNIF</title>
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        <img src="assets/img/escudo.png" width="80">
      </div>
      <h1>RECIBO ESMEFIS</h1>
      <div id="company" class="clearfix">
        <div>ESMEFIS Centro Universitario</div>
        <div>Canal de Miramontes #1776,<br /> Campestre Churubusco 04200, Coyoacán CDMX</div>
        <div>55 5336-9698</div>
        <div><a href="mailto:informes@esmefis.edu.mx">informes@esmefis.edu.mx</a></div>
      </div>
      <div id="project">
        <div><span>NO. RECIBO: </span> ' . htmlspecialchars($receiptId, ENT_QUOTES, 'UTF-8') . '</div>
        <div><span>ALUMNO: </span> ' . $headerData['student_name'] . '</div>
        <div><span>FECHA DE CREACIÓN: </span> ' . $formattedDate . '</div>
        <div><span>FECHA DE IMPRESIÓN: </span> ' . date("d-m-Y") . '</div>
        <div><span>MÉTODO DE PAGO: </span> ' . $paymentMethodLabel . '/' . $paymentInvoiceLabel . '</div>
      </div>
    </header>
    <main>
      <table>
        <thead>
          <tr>
            <th class="desc">DESCRIPCIÓN</th>
            <th>PRECIO/U</th>
            <th>CARGO EXTRA</th>
            <th>IMPORTE</th>
          </tr>
        </thead>
        <tbody>';

// Recorrer el arreglo de filas para generar cada línea del detalle
foreach ($rows as $row) {
  $pdf .= '<tr>
                <td class="desc">' . implode(' ', array_filter([
      $row['concept'],
      $row['concept_subject'] ? '- Materia: ' . $row['concept_subject'] : null,
      $row['concept_subject_child'] ? '| Submateria: ' . $row['concept_subject_child'] : null,
      $row['concept_carreer'] ? '| ' . $row['concept_carreer'] : null,
      $row['concept_month'],
    ])) . '</td>
                <td class="unit">' . $row['cost'] . '</td>
                <td class="unit">' . $row['extra'] . '</td>
                <td class="qty">' . $row['total'] . '</td>
              </tr>';
}

$pdf .= '<tr>
            <td colspan="3" class="grand total">TOTAL</td>
            <td class="grand total">' . $formattedTotal . '</td>
          </tr>
          <tr>
            <td colspan="4" class="grand total"> (' . $letterTotal . ') </td>
          </tr>
        </tbody>
      </table>
      <div id="notices">
        <div></div>
      </div>
    </main>
    <footer>
      ESMEFIS Centro Universitario - Recibo generado por el sistema de control escolar 
    </footer>
  </body>
</html>';

// Generación del PDF usando mPDF
$mpdf = new \Mpdf\Mpdf();

if (isset($headerData['status'])) {
  $watermarks = [
    'confirmed' => 'CONFIRMADO',
    'pending' => 'PENDIENTE',
    'cancelled' => 'CANCELADO',
  ];

  $status = strtolower($headerData['status']);

  if (array_key_exists($status, $watermarks)) {
    $mpdf->SetWatermarkText($watermarks[$status]);
    $mpdf->watermarkTextAlpha = 0.1;
    $mpdf->showWatermarkText = true;
  }
}

/*if (isset($headerData['status']) && strtolower($headerData['status']) === 'canceled') {
  $watermark = new \Mpdf\WatermarkText(
    'CANCELADO',
    72,
    45,
    '#000000',
    0.1
);
$mpdf->SetWatermarkText($watermark);
$mpdf->showWatermarkText = true;
}*/

// Sin RECEIPT_ADMIN_PASSWORD, mPDF genera una contraseña de administrador al azar.
$mpdf->SetProtection(
  ['print', 'copy'],
  (string) $headerData['password'],
  ($_ENV['RECEIPT_ADMIN_PASSWORD'] ?? '') ?: null,
  128
);
$css = file_get_contents("assets/css/receiptPdf.css");
$mpdf->writeHtml($css, 1);
$mpdf->writeHtml($pdf);
$mpdf->output();
?>