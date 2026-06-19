<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "Ski3l011.", "bdcita");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Actualizar departamento si se envió el formulario
if (isset($_POST['actualizar'])) {
    $id_usuario = $_POST['id_usuario'];
    $nuevo_depto = $_POST['departamento'];

    $sql = "UPDATE access SET depto = ? WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("si", $nuevo_depto, $id_usuario);

    if ($stmt->execute()) {
        echo "✅ Departamento actualizado correctamente.";
    } else {
        echo "❌ Error al actualizar: " . $conexion->error;
    }
}

// Consultar personal médico
$result = $conexion->query("SELECT id, nomemp, depto FROM access WHERE rol='medico'");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar departamentos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="header-logos">
        <img src="../img/logo.png" alt="Logo Secretaria de Salud">      
        <img src="../img/logo2.png" alt="Logo CAISES San Felipe">
        <h1 class="text-center mb-4">🔄 Actualizar departamento</h1>
    </div>
<h2>Cambiar departamento del personal médico</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Nombre</th>
        <th>Departamento actual</th>
        <th>Nuevo departamento</th>
        <th>Acción</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <form method="POST">
                <td><?php echo $row['nomemp']; ?></td>
                <td><?php echo $row['depto']; ?></td>
                <td>
                    <select name="departamento" required>
                        <option value="">Seleccione</option>
                        <option value="MODULO1">MÓDULO 1</option>
                        <option value="MODULO2">MÓDULO 2</option>
                        <option value="MODULO3">MÓDULO 3</option>
                        <option value="MODULO4">MÓDULO 4</option>
                        <option value="MODULO5">MÓDULO 5</option>
                        <option value="MODULO6">MÓDULO 6</option>
                        <option value="MODULO7">MÓDULO 7</option>
                        <option value="MODULO8">MÓDULO 8</option>
                        <option value="MODULO9">MÓDULO 9</option>
                        <option value="MODULO10">MÓDULO 10</option>
                        <option value="MODULO11">MÓDULO 11</option>
                        <option value="MODULO12">MÓDULO 12</option>
                        <option value="TAMIZ">TAMIZ</option>
                        <option value="NUTRICION">NUTRICIÓN</option>
                        <option value="PSICOLOGIA">PSICOLOGÍA</option>
                        <option value="SALUDREPRODUCTIVA">SALUD REPRODUCTIVA</option>
                        <option value="CRONICO">CRÓNICOS</option>
                        <option value="EPIDEMIOLOGIA">EPIDEMIOLOGÍA</option>
                        <option value="DENTAL">DENTAL</option>
                        <option value="SERVICIOS AMIGABLES">SERVICIOS AMIGABLES</option>
                    </select>
                </td>
                <td>
                    <input type="hidden" name="id_usuario" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="actualizar">Actualizar</button>
                </td>
            </form>
        </tr>
    <?php } ?>
</table>
	<a href="../public/dashboard_admin.php" class="btn btn-primary btn-lg mx-2">✅ Regresar</a>
	</body>