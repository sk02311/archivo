<?php
include("../config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $contenido = $_POST['contenidoQR'] ?? '';

    // Separar los datos
    parse_str(str_replace("|", "&", $contenido), $datos);

    $noexp     = $datos['Exp'] ?? '';
    $fechacita = $datos['Fecha'] ?? '';
    $horacita  = $datos['Hora'] ?? '';

    // Actualizar estado
    $sql = "UPDATE cita 
            SET estado = 'REALIZADA' 
            WHERE noexp = :noexp AND fechacita = :fechacita AND horacita = :horacita";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':noexp', $noexp);
    $stmt->bindParam(':fechacita', $fechacita);
    $stmt->bindParam(':horacita', $horacita);
    $stmt->execute();

    echo "✅ Cita confirmada como REALIZADA.";
}
?>
