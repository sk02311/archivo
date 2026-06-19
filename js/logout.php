<?php
session_start();

// Limpiar variables de sesión
$_SESSION = [];
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cierre de sesión</title>
    <script>
        // Redirige automáticamente después de 2 segundos
        setTimeout(function(){
            window.location.href = "../public/index.html";
        }, 2000);
    </script>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        .success-message { color: green; }
    </style>
</head>
<body>
    <div class="success-message">
        <h2>✅ Sesión cerrada correctamente</h2>
        <p>Será redirigido al inicio...</p>
    </div>
</body>
</html>
