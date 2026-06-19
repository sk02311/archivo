<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8","root","Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	
    if (isset($_GET["noexp"])) {
        $noexp = $_GET["noexp"];

        $stmt = $conn->prepare("SELECT noexp, nompac, apeppac, apempac, calpac, nupac, colpac, munpac, estpac, telpac 
                                FROM archivo 
                                WHERE noexp = :noexp AND estado_expediente != 'EN_PRESTAMO'");
        $stmt->execute([":noexp" => $noexp]);
        $expediente = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($expediente) {
            echo json_encode($expediente);
        } else {
            echo json_encode(null); // si no existe o ya está prestado
        }
    }
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
