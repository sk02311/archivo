<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Recibir datos del formulario
    $noexp     = $_POST['noexp'];
    $nompac    = strtoupper($_POST['nompac']);
    $apeppac   = strtoupper($_POST['apeppac']);
    $apempac   = strtoupper($_POST['apempac']);
    $curp      = strtoupper($_POST['curp']);
    $calpac    = strtoupper($_POST['calpac']);
    $nupac     = $_POST['nupac'];
    $colpac    = strtoupper($_POST['colpac']);
    $munpac    = strtoupper($_POST['munpac']);
    $estpac    = strtoupper($_POST['estpac']);
    $telpac    = $_POST['telpac'];
	$depto     = $_POST['depto'];
	$estexp    = 'ACTIVO';
	$derhab    = 'NO';

    // Preparar consulta SQL
    $sql = "INSERT INTO archivo 
            (noexp, nompac, apeppac, apempac, curp, calpac, nupac, colpac, munpac, estpac, telpac, depto, estexp, derhab) 
            VALUES (:noexp, :nompac, :apeppac, :apempac, :curp, :calpac, :nupac, :colpac, :munpac, :estpac, :telpac, :depto, :estexp, :derhab)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':noexp'    => $noexp,
        ':nompac'   => $nompac,
        ':apeppac'  => $apeppac,
        ':apempac'  => $apempac,
        ':curp'     => $curp,
        ':calpac'   => $calpac,
        ':nupac'    => $nupac,
        ':colpac'   => $colpac,
        ':munpac'   => $munpac,
        ':estpac'   => $estpac,
        ':telpac'   => $telpac,
		':depto'    => $depto,
		':estexp'   => $estexp,
		':derhab'   => $derhab,
    ]);
	// Obtener el último expediente registrado
$sql = "SELECT MAX(noexp) AS ultimo FROM archivo";
$result = $conn->query($sql);
$row = $result->fetch(PDO::FETCH_ASSOC);

// Calcular el siguiente expediente
$siguienteExpediente = $row['ultimo'] + 1;
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Registro Exitoso</title>
        <style>
            body {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                background-color: #f0f0f0;
                font-family: sans-serif;
            }
            .success-message {
                background: white;
                padding: 40px;
                border-radius: 8px;
                text-align: center;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            }
            .success-message h2 {
                color: green;
            }
        </style>
        <script>
            // Redirige automáticamente después de 2 segundos
            setTimeout(function(){
                window.location.href = "regexp.php";
            }, 2000);
        </script>
    </head>
    <body>
        <div class="success-message">
            <h2>✅ Registro guardado exitosamente</h2>
            <p>Será redirigido al panel de captura...!!!</p>
        </div>
    </body>
    </html>
    <?php
} catch (PDOException $e) {
    echo "Error al guardar: " . $e->getMessage();
}
?>