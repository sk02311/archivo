<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Obtener el último expediente
    $sql = "SELECT MAX(noexp) AS ultimo FROM archivo";
    $result = $conn->query($sql);
    $row = $result->fetch(PDO::FETCH_ASSOC);

    // Calcular el siguiente expediente
    $siguienteExpediente = $row['ultimo'] + 1;
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Médica San Felipe CAISES</title>
    <link rel="stylesheet" href="../css/style2.css">
</head>
<body>
	<div class="header-logos">
    	<img src="../img/logo.png" alt="Logo Secretaria de Salud">
    		<h1 style="text-align:center;">Captura y registro para archivo clínico  <br> CAISES San Felipe</h1>
    	<img src="../img/logo2.png" alt="Logo CAISES San Felipe">
	</div>

        <form action="../js/registrar.php" method="POST">
    		<label for="noexp">No. exp:</label>
    		<input type="number" id="noexp" name="noexp" value="<?php echo $siguienteExpediente; ?>" readonly>
            
            <label for="nompac">Nombre(s):</label>
            <input type="text" id="nompac" name="nompac" placeholder="Nombre del paciente" required style="text-transform: uppercase;">
            
            <label for="apeppac">Paterno:</label>
            <input type="text" id="apeppac" name="apeppac" placeholder="Apellido paterno del paciente" required style="text-transform: uppercase;">
            
            <label for="apempac">Materno:</label>
            <input type="text" id="apempac" name="apempac" placeholder="Apellido materno del paciente" required style="text-transform: uppercase;">
            
            <label for="curp">CURP:</label>
            <input type="text" id="curp" name="curp" placeholder="CURP" required pattern="[A-Z0-9]{18}" maxlength="18" style="text-transform: uppercase;">
            
            <label for="calpac">Calle:</label>
            <input type="text" id="calpac" name="calpac" placeholder="Calle" required style="text-transform: uppercase;">
			
			<label for="nupac">Número:</label>
            <input type="text" id="nupac" name="nupac" placeholder="Número">

			<label for="colpac">Colonia:</label>
            <input type="text" id="colpac" name="colpac" placeholder="Colonia" required style="text-transform: uppercase;">
			
			<label for="munpac">Municipio:</label>
            <input type="text" id="munpac" name="munpac" placeholder="Municipio" required style="text-transform: uppercase;">
			
			<label for="estpac">Estado:</label>
            <input type="text" id="estpac" name="estpac" placeholder="Estado" required style="text-transform: uppercase;">
            
            <label for="telpac">Teléfono:</label>
            <input type="telpac" id="telpac" name="telpac" placeholder="Captura el número del paciente">
			
			<label for="depto">Departamento:</label>
            <select id="depto" name="depto" required>
                <option value="" disabled selected>Seleccione una departamento</option>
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

			<div class="form-buttons">
				<button type="submit" name="accion" value="guardar">Guardar</button>
				<button type="button" onclick="window.location.href='../js/editar.php'">Editar</button>
				<button type="button" onclick="window.location.href='../public/dashboard_admin.php'">Regresar</button>
			</div>
        </form>
    </div>
		<footer>
    		<p>2026 <a href="https://www.linkedin.com/in/skiel-mr/">@Skiel</a> Todos los derechos reservados.</p>
		</footer>
</body>
</html>