<?php
// Configuración de conexión a la base de datos
$host = "localhost";
$dbname = "bdcita";
$username = "root";
$password = "Ski3l011.";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error en la conexión: " . $e->getMessage());
}

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST["correo"]);

    // Verificar si el correo existe
    $stmt = $pdo->prepare("SELECT id FROM access WHERE mail = :correo");
    $stmt->bindParam(":correo", $correo, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Generar token único
        $token = bin2hex(random_bytes(50));
        $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Guardar token en la base de datos
        $stmt = $pdo->prepare("INSERT INTO recuperacion (usuario_id, token, expira) VALUES (:usuario_id, :token, :expira)");
        $stmt->bindParam(":usuario_id", $usuario["id"], PDO::PARAM_INT);
        $stmt->bindParam(":token", $token, PDO::PARAM_STR);
        $stmt->bindParam(":expira", $expira, PDO::PARAM_STR);
        $stmt->execute();

        // Enviar correo con enlace de recuperación
        $enlace = "http://amcssf.com/reset_password.php?token=" . $token;
        $asunto = "Recuperación de contraseña - Agenda Médica San Felipe CAISES";
        $mensaje = "Haz clic en el siguiente enlace para restablecer tu contraseña:\n\n" . $enlace;
        $cabeceras = "From: emartinezro@guanajuato.gob.mx";

        if (mail($correo, $asunto, $mensaje, $cabeceras)) {
            echo "<p style='color:green;'>Se ha enviado un enlace de recuperación a su correo.</p>";
        } else {
            echo "<p style='color:red;'>Error al enviar el correo.</p>";
        }
    } else {
        echo "<p style='color:red;'>El correo no está registrado.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
    <link rel="stylesheet" href="../css/style2.css">
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="../img/logo.png" alt="Logo Secretaria de Salud">
            <h1>Agenda Médica CAISES San Felipe</h1>
        </div>

        <form action="js/recuperar.php" method="POST" class="login-form">
            <h2>Recuperar Contraseña</h2>
            
            <label for="correo">Correo electrónico:</label>
            <input type="email" id="correo" name="correo" placeholder="Ingrese su correo" required>

            <button type="submit">Enviar enlace</button>
		    <br>
			<br>
			<a href="../public/index.html">Regresar al inicio</a>
        </form>
		<p>2026 <a href="https://www.linkedin.com/in/skiel-mr/">@Skiel</a> Todos los derechos reservados.</p>
    </div>
</body>
</html>