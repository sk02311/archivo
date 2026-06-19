<?php
$conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8","root","Ski3l011.");
$depto = $_GET["depto"];
$stmt = $conn->prepare("SELECT nomemp, rfc FROM access WHERE depto = :depto");
$stmt->execute([":depto"=>$depto]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
<?php