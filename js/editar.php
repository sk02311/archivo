<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $paciente = null;

    // Buscar paciente
    if (isset($_POST['buscar'])) {
        $criterio = $_POST['criterio'];
        $valor = $_POST['valor'];

        if ($criterio == "noexp") {
            $sql = "SELECT * FROM archivo WHERE noexp = :valor";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':valor', $valor, PDO::PARAM_INT);
        } else {
            $sql = "SELECT * FROM archivo 
                    WHERE nompac LIKE :valor OR apeppac LIKE :valor OR apempac LIKE :valor";
            $stmt = $conn->prepare($sql);
            $valor = "%".$valor."%";
            $stmt->bindParam(':valor', $valor, PDO::PARAM_STR);
        }

        $stmt->execute();
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Actualizar paciente
    if (isset($_POST['actualizar'])) {
        $sql = "UPDATE archivo SET 
                    nompac=:nompac, apeppac=:apeppac, apempac=:apempac, curp=:curp,
                    calpac=:calpac, nupac=:nupac, colpac=:colpac, munpac=:munpac,
                    estpac=:estpac, telpac=:telpac, depto=:depto
                WHERE noexp=:noexp";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nompac'   => strtoupper($_POST['nompac']),
			':apeppac'  => strtoupper($_POST['apeppac']),
			':apempac'  => strtoupper($_POST['apempac']),
			':curp'     => strtoupper($_POST['curp']),
			':calpac'   => strtoupper($_POST['calpac']),
			':nupac'    => strtoupper($_POST['nupac']),
			':colpac'   => strtoupper($_POST['colpac']),
			':munpac'   => strtoupper($_POST['munpac']),
			':estpac'   => strtoupper($_POST['estpac']),
			':telpac'   => strtoupper($_POST['telpac']),
			':depto'    => strtoupper($_POST['depto']),
			':noexp'    => $_POST['noexp'] // expediente se queda tal cual
        ]);
        echo "<p style='color:green;text-align:center;'>Datos actualizados correctamente.</p>";
    }
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <div class="login-container">
    <div class="logo">
        <img src="../img/logo.png" alt="Logo Secretaria de Salud">
    </div>
    <meta charset="UTF-8">
    <title>Buscar y Editar Paciente</title>
    <link rel="stylesheet" href="../css/style2.css">
</head>
<body>
    <h1 style="text-align:center;">Buscar y Editar Paciente</h1>

    <!-- Formulario de búsqueda -->
    <form method="POST" style="text-align:center;">
        <label for="criterio">Buscar por:</label>
        <select name="criterio" id="criterio" required>
            <option value="noexp">Número de expediente</option>
        </select>
        <input type="text" name="valor" placeholder="Ingrese valor" required>
        <button type="submit" name="buscar">Buscar</button>
		<button type="button" onclick="window.location.href='../public/dashboard_admin.php'">Regresar</button>
    </form>

    <?php if ($paciente): ?>
    <!-- Formulario de edición -->
    <form method="POST" style="margin:20px auto; width:60%;">
        <input type="hidden" name="noexp" value="<?php echo $paciente['noexp']; ?>">

        <label>Nombre(s):</label>
        <input type="text" name="nompac" value="<?php echo $paciente['nompac']; ?>" required style="text-transform: uppercase;">

        <label>Paterno:</label>
        <input type="text" name="apeppac" value="<?php echo $paciente['apeppac']; ?>" required style="text-transform: uppercase;">

        <label>Materno:</label>
        <input type="text" name="apempac" value="<?php echo $paciente['apempac']; ?>" required style="text-transform: uppercase;">

        <label>CURP:</label>
        <input type="text" name="curp" value="<?php echo $paciente['curp']; ?>" required pattern="[A-Z0-9]{18}" maxlength="18" style="text-transform: uppercase;">

        <label>Calle:</label>
        <input type="text" name="calpac" value="<?php echo $paciente['calpac']; ?>" required style="text-transform: uppercase;">

        <label>Número:</label>
        <input type="text" name="nupac" value="<?php echo $paciente['nupac']; ?>">

        <label>Colonia:</label>
        <input type="text" name="colpac" value="<?php echo $paciente['colpac']; ?>" required style="text-transform: uppercase;">

        <label>Municipio:</label>
        <input type="text" name="munpac" value="<?php echo $paciente['munpac']; ?>" required style="text-transform: uppercase;">

        <label>Estado:</label>
        <input type="text" name="estpac" value="<?php echo $paciente['estpac']; ?>" required style="text-transform: uppercase;">

        <label>Teléfono:</label>
        <input type="text" name="telpac" value="<?php echo $paciente['telpac']; ?>" required>

        <label>Departamento:</label>
        <select name="depto" required>
            <option value="<?php echo $paciente['depto']; ?>" selected><?php echo $paciente['depto']; ?></option>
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

        <br><br>
        <button type="submit" name="actualizar">Actualizar</button>
		<button type="button" onclick="window.location.href='../public/dashboard_admin.php'">Regresar</button>
    </form>
    <?php elseif (isset($_POST['buscar'])): ?>
        <p style="text-align:center; color:red;">No se encontraron resultados.</p>
    <?php endif; ?>
		<footer>
    		<p>2026 <a href="https://www.linkedin.com/in/skiel-mr/">@Skiel</a> Todos los derechos reservados.</p>
		</footer>
</body>
</html>