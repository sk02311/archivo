<?php
require_once __DIR__ . "/../libs/phpqrcode/qrlib.php";

$depto       = $_SESSION['depto'] ?? '';
$noexp       = $_POST['noexp'] ?? '';
$fechacita   = $_POST['fechacita'] ?? '';
$horacita    = $_POST['horacita'] ?? '';
$diagnostico = $_POST['diagnostico'] ?? '';

// Contenido del QR
$contenidoQR = "Depto:$depto|Exp:$noexp|Fecha:$fechacita|Hora:$horacita|Diag:$diagnostico";

// Nombre único para el archivo
$nombreArchivo = "../Qr/qr_cita_" . $noexp . "_" . time() . ".png";

// Generar QR
QRcode::png($contenidoQR, $nombreArchivo, QR_ECLEVEL_L, 4);

echo "✅ QR generado en $nombreArchivo";
?>
