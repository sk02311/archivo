<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}
?>
