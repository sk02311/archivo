<?php
include("../procesos/auth.php");
try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Mes actual
    $mesActual = date('m');
    $anioActual = date('Y');

    // Total de consultas registradas por módulo
    $sqlTotal = "SELECT depto, COUNT(*) AS total_consultas 
                 FROM cita 
                 WHERE MONTH(fechacita) = :mes AND YEAR(fechacita) = :anio 
                 GROUP BY depto";
    $stmtTotal = $conn->prepare($sqlTotal);
    $stmtTotal->execute([':mes' => $mesActual, ':anio' => $anioActual]);
    $consultasPorModulo = $stmtTotal->fetchAll(PDO::FETCH_ASSOC);

    // Consultas brindadas (ya realizadas)
    $sqlBrindadas = "SELECT COUNT(*) AS brindadas 
                     FROM cita 
                     WHERE MONTH(fechacita) = :mes AND YEAR(fechacita) = :anio AND estado = 'REALIZADA'";
    $stmtBrindadas = $conn->prepare($sqlBrindadas);
    $stmtBrindadas->execute([':mes' => $mesActual, ':anio' => $anioActual]);
    $consultasBrindadas = $stmtBrindadas->fetch(PDO::FETCH_ASSOC)['brindadas'];

    // Consultas por brindar (pendientes)
    $sqlPendientes = "SELECT COUNT(*) AS pendientes 
                      FROM cita 
                      WHERE MONTH(fechacita) = :mes AND YEAR(fechacita) = :anio AND estado = 'PENDIENTE'";
    $stmtPendientes = $conn->prepare($sqlPendientes);
    $stmtPendientes->execute([':mes' => $mesActual, ':anio' => $anioActual]);
    $consultasPendientes = $stmtPendientes->fetch(PDO::FETCH_ASSOC)['pendientes'];

    // Expedientes pendientes por devolver
    $sqlExpedientes = "SELECT COUNT(*) AS exp_pendientes 
                       FROM archivo 
                       WHERE estado_expediente = 'PENDIENTE_DEVOLVER'";
    $stmtExpedientes = $conn->query($sqlExpedientes);
    $expPendientes = $stmtExpedientes->fetch(PDO::FETCH_ASSOC)['exp_pendientes'];

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Médico</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
	<div class="header-logos">
    	<img src="../img/logo.png" alt="Logo Secretaria de Salud">
    	<img src="../img/logo2.png" alt="Logo CAISES San Felipe">
	</div>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h1 class="text-center mb-4">📊 Panel Médico - CAISES San Felipe</h1>

        <div class="row text-center">
            <div class="col-md-3">
                <div class="card bg-primary text-white mb-3">
                    <div class="card-body">
                        <h5>Total Consultas Mes</h5>
                        <h2>
                            <?php 
                            $totalMes = 0;
                            foreach ($consultasPorModulo as $c) $totalMes += $c['total_consultas'];
                            echo $totalMes;
                            ?>
                        </h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-success text-white mb-3">
                    <div class="card-body">
                        <h5>Consultas Brindadas</h5>
                        <h2><?php echo $consultasBrindadas; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-warning text-dark mb-3">
                    <div class="card-body">
                        <h5>Consultas por Brindar</h5>
                        <h2><?php echo $consultasPendientes; ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card bg-danger text-white mb-3">
                    <div class="card-body">
                        <h5>Expedientes por Devolver</h5>
                        <h2><?php echo $expPendientes; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <h3 class="mt-4 text-center">📌 Consultas programadas por Módulo</h3>
        <table class="table table-bordered table-striped mt-3 text-center">
            <thead class="table-dark">
                <tr>
                    <th>Módulo</th>
                    <th>Total Consultas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($consultasPorModulo as $fila): ?>
                <tr>
                    <td><?php echo $fila['depto']; ?></td>
                    <td><?php echo $fila['total_consultas']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
		<p>2026 <a href="https://www.linkedin.com/in/skiel-mr/">@Skiel</a> Todos los derechos reservados.</p>
	<footer class="user-info">
	    <p style="display:inline; margin:0; padding-right:10px;">
        <strong>Usuario en sesión RFC: </strong><?php echo htmlspecialchars($rfcUsuario); ?></p>
		<form action="../js/logout.php" method="post" style="margin-top:5px;">
			<button type="submit">🔒 Cerrar sesión</button>
		</form>
	</footer>
</body>
</html>
<style>
.footer-content {
    display: flex;
    justify-content: space-between; /* RFC a la izquierda, botón a la derecha */
    align-items: center;
}
.footer-content form {
    margin: 0; /* elimina margen extra */
}
.user-info {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background-color: #28a745; /* verde Bootstrap */
    color: white;
    text-align: left;
    padding: 0px;
    font-weight: bold;
}
.user-info p {
    display: inline;
    margin: 0;
    padding-right: 5px;
}
</style>