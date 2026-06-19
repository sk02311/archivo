<?php
session_start();

try {
    $pdo = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $rfc = strtoupper(trim($_POST["rfc"]));
        $passwordInput = trim($_POST["pass"]);

        // Validar formato RFC
        if (!preg_match("/^[A-Z0-9]{13}$/", $rfc)) {
            echo "<p style='color:red; text-align:center;'>Formato de RFC inválido.</p>";
            exit;
        }

        $stmt = $pdo->prepare("SELECT id, rfc, pass, rol, depto, nomemp FROM access WHERE rfc = :rfc LIMIT 1");
        $stmt->bindParam(":rfc", $rfc, PDO::PARAM_STR);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($passwordInput, $usuario["pass"])) {
            session_regenerate_id(true);
            $_SESSION["usuario_id"]  = $usuario["id"];
            $_SESSION["usuario_rfc"] = strtoupper($usuario["rfc"]);
			$_SESSION["usuario_nomemp"] = $usuario["nomemp"];
            $_SESSION["usuario_rol"] = $usuario["rol"];
			$_SESSION["usuario_depto"] = $usuario["depto"];

            switch ($usuario["rol"]) {
                case "admin":
                    header("Location: ../public/dashboard_admin.php");
                    break;
                case "medico":
                    header("Location: ../public/agenda.php");
                    break;
                default:
                    header("Location: ../public/dashboard_medico.php");
            }
            exit;
        } else {
            echo "<p style='color:red; text-align:center;'>RFC o contraseña incorrectos.</p>";
            echo "<p style='text-align:center;'><a href='../public/index.html'>Volver al inicio</a></p>";
        }
    }
} catch (PDOException $e) {
    die("Error de conexión con la base de datos.");
}
?>
