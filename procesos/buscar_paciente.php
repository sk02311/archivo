<?php
header('Content-Type: application/json; charset=utf-8');

try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if(isset($_GET['noexp'])) {
        $noexp = $_GET['noexp'];
        $sql = "SELECT * FROM archivo WHERE noexp = :noexp LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':noexp', $noexp, PDO::PARAM_INT);
        $stmt->execute();
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);

        if($paciente) {
            echo json_encode($paciente);
        } else {
            echo json_encode([]);
        }
    }
} catch(PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>