<?php
try {
    $conn = new PDO("mysql:host=localhost;dbname=bdcita;charset=utf8", "root", "Ski3l011.");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $fechaSalida = date("Y-m-d H:i:s");

    // Procesar confirmación
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["confirmar"])) {
        $depto = $_POST["depto"];
        $rfc = $_POST["nomemp"];
        $observaciones = $_POST["observaciones"] ?? "";

        if (!empty($_POST["expedientes"])) {
            foreach ($_POST["expedientes"] as $noexp) {
                $stmt = $conn->prepare("INSERT INTO prestamos (usuario_rfc, depto, noexp, fechasalida, observaciones) 
                                        VALUES (:rfc, :depto, :noexp, :fechasalida, :observaciones)");
                $stmt->execute([
                    ":rfc" => $rfc,
                    ":depto" => $depto,
                    ":noexp" => $noexp,
                    ":fechasalida" => $fechaSalida,
                    ":observaciones" => $observaciones
                ]);

                $update = $conn->prepare("UPDATE archivo SET estado_expediente = 'EN_PRESTAMO' WHERE noexp = :noexp");
                $update->execute([":noexp" => $noexp]);
            }
        }
        echo "<p style='color:green; text-align:center;'>✅ Expedientes registrados en préstamo correctamente.</p>";
    }
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Salida de Expedientes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
	<div class="header-logos">
    	<img src="../img/logo.png" alt="Logo Secretaria de Salud">		
    	<img src="../img/logo2.png" alt="Logo CAISES San Felipe">
		<h1 class="text-center mb-4">📦 Salida de Expedientes</h1>
	</div>
<div class="container mt-4">
    <form method="POST" id="formSalida">
        <div class="card mb-4">
            <div class="card-body">
                <p><strong>Fecha de salida:</strong> <?php echo $fechaSalida; ?></p>
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label for="depto">Departamento:</label>
                        <select id="depto" name="depto" class="form-control" required>
                            <option value="" disabled selected>Seleccione un departamento</option>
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
                    </div>
                    <div class="col-md-4">
                        <label for="nomemp">Solicitante:</label>
                        <select id="nomemp" name="nomemp" class="form-control" required  style="text-transform: uppercase;">
                            <option value="" disabled selected>Seleccione un solicitante</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input para número de expediente -->
        <div class="card mb-4">
            <div class="card-body">
                <label for="noexp">Número de expediente:</label>
                <input type="text" id="noexp" class="form-control" placeholder="Ingrese No. Exp y presione Enter">
            </div>
        </div>

		<h3 class="mb-3">Expedientes seleccionados</h3>
			<table class="table table-bordered table-striped text-center">
				<thead class="table-dark">
					<tr>
						<th>Acción</th>
						<th>No. Exp</th>
						<th>Nombre</th>
						<th>Paterno</th>
						<th>Materno</th>
						<th>Dirección</th>
						<th>Teléfono</th>
					</tr>
				</thead>
				<tbody id="tablaExpedientes"></tbody>
			</table>

			<div class="card mt-4">
				<div class="card-body">
					<label for="observaciones"><strong>Observaciones:</strong></label>
					<textarea id="observaciones" name="observaciones" class="form-control" rows="4"></textarea>
				</div>
			</div>

        	<!-- Botón de confirmar salida -->
        	<div class="text-center mt-3">
				<button type="submit" name="confirmar" class="btn btn-success btn-lg">Confirmar Salida</button>
				<a href="../public/dashboard_admin.php" class="btn btn-primary btn-lg mx-2">✅ Regresar</a>
        	</div>
    	</form>
	</div>

<script>
// Cargar solicitantes según departamento
document.getElementById("depto").addEventListener("change", function() {
    let depto = this.value;
    fetch("../procesos/get_nomemp.php?depto=" + depto)
        .then(res => res.json())
        .then(data => {
            let usuarioSelect = document.getElementById("nomemp");
            usuarioSelect.innerHTML = '<option value="" disabled selected>Seleccione un solicitante</option>';
            data.forEach(u => {
                let opt = document.createElement("option");
                opt.value = u.rfc;
                opt.textContent = u.nomemp + " (" + u.rfc + ")";
                usuarioSelect.appendChild(opt);
            });
        });
});
// Java para listar expediente al listado con Enter
document.getElementById("noexp").addEventListener("keypress", function(e) {
    if (e.key === "Enter") {
        e.preventDefault();
        let noexp = this.value;
        fetch("../procesos/get_expsal.php?noexp=" + noexp)
            .then(res => res.json())
            .then(exp => {
                if (exp) {
                    let tbody = document.getElementById("tablaExpedientes");
                    let tr = document.createElement("tr");
                    tr.innerHTML = `
                        <td>
                            <button type="button" class="btn btn-danger btn-sm quitar-exp">Quitar</button>
                            <input type="hidden" name="expedientes[]" value="${exp.noexp}">
                        </td>
                        <td>${exp.noexp}</td>
                        <td>${exp.nompac}</td>
                        <td>${exp.apeppac}</td>
                        <td>${exp.apempac}</td>
                        <td>${exp.calpac} ${exp.nupac}, ${exp.colpac}, ${exp.munpac}, ${exp.estpac}</td>
                        <td>${exp.telpac}</td>
                    `;
                    tbody.appendChild(tr);
                    document.getElementById("noexp").value = "";
                }
            });
    }
});
// Evento java para quitar expediente
document.getElementById("tablaExpedientes").addEventListener("click", function(e) {
    if (e.target.classList.contains("quitar-exp")) {
        e.target.closest("tr").remove();
    }
});
</script>
</body>
</html>