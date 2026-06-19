<?php
session_start();

// Verificar que el usuario esté autenticado
if (!isset($_SESSION["usuario_rfc"])) {
    header("Location: index.html");
    exit;
}

// Variables de sesión disponibles
$rfcUsuario   = $_SESSION["usuario_rfc"];
$nombreUsuario = $_SESSION["usuario_nomemp"];
$deptoUsuario = $_SESSION["usuario_depto"]; // ✅ ahora sí existe porque lo guardaste en login.php
$rolUsuario   = $_SESSION["usuario_rol"];   // opcional, si quieres usar el rol
?>