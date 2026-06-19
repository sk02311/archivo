<?php
// --- CONSULTAR EXPEDIENTE EN PRESTAMO ---
if (isset($_GET["noexp"])) {
    try {
        $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8","root","Ski3l011.");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $noexp = $_GET["noexp"];

        $sql = "SELECT a.noexp, a.nompac, a.apeppac, a.apempac,
                       CONCAT(a.calpac, ' ', a.nupac, ', ', a.colpac, ', ', a.munpac, ', ', a.estpac) AS direccion,
                       p.usuario_rfc AS rfc,
                       acc.nomemp AS solicitante,
                       p.depto, p.fechasalida, p.observaciones
                FROM archivo a
                INNER JOIN prestamos p ON a.noexp = p.noexp
                INNER JOIN access acc ON p.usuario_rfc = acc.rfc
                WHERE a.noexp = :noexp 
                  AND TRIM(UPPER(a.estado_expediente)) = 'EN_PRESTAMO'
                ORDER BY p.fechasalida DESC 
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->execute([":noexp" => $noexp]);
        $exp = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode($exp ?: ["error" => "⚠️ Expediente no encontrado o no está en préstamo"]);
    } catch (PDOException $e) {
        echo json_encode(["error" => $e->getMessage()]);
    }
    exit;
}

// --- PROCESAR REINGRESO ---
if (isset($_POST["confirmarEntrada"]) && !empty($_POST["expedientes"])) {
    try {
        $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8","root","Ski3l011.");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $observaciones = $_POST["observaciones"] ?? "";
        $fechaentrada = date("Y-m-d H:i:s");

        foreach ($_POST["expedientes"] as $noexp) {
            // 1. Actualizar archivo a ACTIVO
            $stmt1 = $conn->prepare("UPDATE archivo SET estado_expediente = 'ACTIVO' WHERE noexp = :noexp");
            $stmt1->execute([":noexp" => $noexp]);

            // 2. Obtener el último préstamo sin fechaentrada
            $stmt2 = $conn->prepare("SELECT id FROM prestamos WHERE noexp = :noexp AND fechaentrada IS NULL ORDER BY fechasalida DESC LIMIT 1");
            $stmt2->execute([":noexp" => $noexp]);
            $prestamo = $stmt2->fetch(PDO::FETCH_ASSOC);

            if ($prestamo) {
                // 3. Actualizar ese préstamo con fechaentrada y observaciones
                $stmt3 = $conn->prepare("UPDATE prestamos SET fechaentrada = :fechaentrada, observaciones = :observaciones WHERE id = :id");
                $stmt3->execute([
                    ":fechaentrada" => $fechaentrada,
                    ":observaciones" => strtoupper($observaciones),
                    ":id" => $prestamo["id"]
                ]);
            }
        }

        echo "<script>alert('✅ Expedientes reingresados correctamente'); window.location='entrada.php';</script>";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    exit;
}
?>
