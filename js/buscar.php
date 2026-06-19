<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $resultados = [];

    if (isset($_POST['buscar'])) {
        $noexp    = trim($_POST['noexp']);
        $nombre   = trim($_POST['nompac']);
        $paterno  = trim($_POST['apeppac']);
        $materno  = trim($_POST['apempac']);

        // 🔹 Construir consulta dinámica
        $sql = "SELECT * FROM archivo WHERE 1=1";
        $params = [];

        if ($noexp !== "") {
            $sql .= " AND noexp = :noexp";
            $params[':noexp'] = $noexp;
        }
        if ($nombre !== "") {
            $sql .= " AND nompac = :nompac";
            $params[':nompac'] = $nombre;
        }
        if ($paterno !== "") {
            $sql .= " AND apeppac = :apeppac";
            $params[':apeppac'] = $paterno;
        }
        if ($materno !== "") {
            $sql .= " AND apempac = :apempac";
            $params[':apempac'] = $materno;
        }

        $stmt = $conn->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }

        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<div class="header-logos">
    	<img src="../img/logo.png" alt="Logo Secretaria de Salud">
    		<h1 style="text-align:center;">Captura y registro para archivo clínico  <br> CAISES San Felipe</h1>
    	<img src="../img/logo2.png" alt="Logo CAISES San Felipe">
	</div>
    <meta charset="UTF-8">
    <title>Buscar Paciente</title>
    <link rel="stylesheet" href="../css/style-buscar.css">
</head>
<body>
    <h1 style="text-align:center;">Buscar Paciente</h1>

	<form method="POST" style="text-align:center;">
		<label>Número de expediente:</label>
		<input type="text" name="noexp"><br><br>

		<label>Nombre:</label>
		<input type="text" name="nompac"><br><br>

		<label>Apellido paterno:</label>
		<input type="text" name="apeppac"><br><br>

		<label>Apellido materno:</label>
		<input type="text" name="apempac"><br><br>

		<button type="submit" name="buscar">Buscar</button>
		<button type="button" onclick="window.location.href='../public/dashboard_admin.php'">Regresar</button>
	</form>

    <?php if (!empty($resultados)): ?>
        <h2 style="text-align:center;">Resultados</h2>
        <table border="1" style="margin:auto; width:90%; border-collapse:collapse;">
            <tr>
                <th>No. Exp</th>
                <th>Nombre</th>
                <th>Paterno</th>
                <th>Materno</th>
                <th>CURP</th>
                <th>Teléfono</th>
                <th>Departamento</th>
            </tr>
            <?php foreach ($resultados as $paciente): ?>
            <tr>
                <td><?php echo $paciente['noexp']; ?></td>
                <td><?php echo $paciente['nompac']; ?></td>
                <td><?php echo $paciente['apeppac']; ?></td>
                <td><?php echo $paciente['apempac']; ?></td>
                <td><?php echo $paciente['curp']; ?></td>
                <td><?php echo $paciente['telpac']; ?></td>
                <td><?php echo $paciente['depto']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php elseif (isset($_POST['buscar'])): ?>
        <p style="text-align:center; color:red;">No se encontraron resultados.</p>
    <?php endif; ?>
	<footer>
    	<p>2026 <a href="https://www.linkedin.com/in/skiel-mr/">@Skiel</a> Todos los derechos reservados.</p>
	</footer>
</body>
</html>
