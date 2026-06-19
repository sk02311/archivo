<?php
include("../procesos/auth.php");
try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Contadores
    $activos = $conn->query("SELECT COUNT(*) FROM archivo WHERE estexp='ACTIVO'")->fetchColumn();
    $baja = $conn->query("SELECT COUNT(*) FROM archivo WHERE estexp='FINADO'")->fetchColumn();
    $depurados = $conn->query("SELECT COUNT(*) FROM archivo WHERE estexp='DEPURADO'")->fetchColumn();
    $total = $conn->query("SELECT COUNT(*) FROM archivo")->fetchColumn();

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<style>
    .cont-numero {
        font-size: 3.5rem;   /* tamaño grande */
        font-weight: bold;   /* negrita */
        text-align: center;  /* centrado horizontal */
        color: #fff;         /* color blanco */
        text-shadow: 2px 2px 4px rgba(0,0,0,0.4); /* sombra ligera */
        margin: 0;           /* elimina márgenes extra */
    }
</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Agenda Médica</title>
	<div class="header-logos">
    	<img src="../img/logo.png" alt="Logo Secretaria de Salud">
    	<img src="../img/logo2.png" alt="Logo CAISES San Felipe">
	</div>
    <meta charset="UTF-8">
    	<title>Dashboard Archivo Clínico</title>
    	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4">Resumen de Expedientes</h1>
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Activos</h5>
                    <p class="cont-numero"><?php echo $activos; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Finados</h5>
                    <p class="cont-numero"><?php echo $baja; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white text-center bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Depurados</h5>
                    <p class="cont-numero"><?php echo $depurados; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-dark text-center bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total</h5>
                    <p class="cont-numero"><?php echo $total; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
	
    <div class="text-center mt-5">
        <a href="../js/regexp.php" class="btn btn-success btn-lg mx-2">➕ Registro</a>
        <a href="../js/buscar.php" class="btn btn-primary btn-lg mx-2">🔍 Buscar</a>
		<a href="../js/editar.php" class="btn btn-primary btn-lg mx-2">📝 Editar Datos</a>
		<a href="../js/salidas.php" class="btn btn-primary btn-lg mx-2">📦 Salidas expedientes</a>
		<a href="../js/entradas.php" class="btn btn-primary btn-lg mx-2">📥 Entradas expedientes</a>
		<a href="../js/camdepto.php" class="btn btn-primary btn-lg mx-2">🔄 Actualizar depto</a>
    </div>
</div>
	<p>2026 <a href="https://www.linkedin.com/in/skiel-mr/">@Skiel</a> Todos los derechos reservados.</p>
	<footer class="user-info">
	    <p style="display:inline; margin:0; padding-right:5px;">
        <strong>Usuario en sesión RFC: </strong><?php echo htmlspecialchars($rfcUsuario); ?></p>
		<form action="../js/logout.php" method="post" style="margin-top:5px;">
			<button type="submit" align="right">🔒 Cerrar sesión</button>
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