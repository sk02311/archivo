<?php
session_start();
if (!isset($_SESSION["usuario_rfc"])) {
    header("Location: index.html");
    exit;
}
$rfcUsuario = $_SESSION["usuario_rfc"];
?>