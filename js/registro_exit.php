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
    $nomemp = trim($_POST["nomemp"]);
	$rfc = trim($_POST["rfc"]);
	$passwordInput = trim($_POST["pass"]);
    $correo = trim($_POST["correo"]);
	$rol = trim($_POST["rol"]);
	$depto = trim($_POST["depto"]);

    // Encriptar contraseña
    $passwordHash = password_hash($passwordInput, PASSWORD_DEFAULT);

    // Insertar usuario en la base de datos
    $stmt = $pdo->prepare("INSERT INTO access (nomemp, rfc, pass, mail, rol, depto) VALUES (:nomemp, :rfc, :pass, :correo, :rol, :depto)");
	$stmt->bindParam(":nomemp", strtoupper($nomemp), PDO::PARAM_STR);
	$stmt->bindParam(":rfc", strtoupper($rfc), PDO::PARAM_STR);
    $stmt->bindParam(":pass", $passwordHash, PDO::PARAM_STR);
	$stmt->bindParam(":correo", $correo, PDO::PARAM_STR);
	$stmt->bindParam(":rol", strtoupper($rol), PDO::PARAM_STR);
	$stmt->bindParam(":depto", strtoupper($depto), PDO::PARAM_STR);

 if ($stmt->execute()) {
    // Mostrar pantalla de éxito
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registro Exitoso</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="login-container">
            <div class="logo">
                <img src="../img/logo.png" alt="Logo Secretaria de Salud">
                <h1>Agenda Médica CAISES San Felipe</h1>
            </div>

            <div class="success-message">
                <h2>✅ Registro exitoso</h2>
                <p>Su cuenta ha sido creada correctamente. Ahora puede iniciar sesión.</p>
                <br>
                <a href="../public/index.html">
                    <button>Ir al inicio</button>
                </a>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    echo "<p style='color:red;'>Error al registrar usuario.</p>";
}
}
?>