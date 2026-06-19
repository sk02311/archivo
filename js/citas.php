<?php
include("../procesos/authsk.php"); // aquí obtienes $rfcUsuario y $deptoUsuario
header('Content-Type: application/json; charset=utf-8');

try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta uniendo cita con archivo y filtrando por depto del usuario en sesión
    $sql = "SELECT c.id, c.fechacita, c.horacita, c.diagnostico, c.estado, a.nompac, a.apeppac, a.apempac
            FROM cita c
            INNER JOIN archivo a ON c.noexp = a.noexp
            WHERE c.depto = :depto";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':depto', $deptoUsuario, PDO::PARAM_STR);
    $stmt->execute();

    $citas = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $citas[] = [
            "id"    => $row["id"],
            "title" => $row["nompac"] . " " . $row["apeppac"] . " " . $row["apempac"]. " - " . $row["diagnostico"],
            "start" => $row["fechacita"] . "T" . $row["horacita"],
            "extendedProps" => [
                "estado"      => $row["estado"],
                "diagnostico" => $row["diagnostico"],
                "rfc"         => $rfcUsuario,
                "depto"       => $deptoUsuario
            ],
            "color" => ($row["estado"] === "PENDIENTE") ? "#ffc107" : "#28a745"
        ];
    }

    echo json_encode($citas);

} catch(PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>
