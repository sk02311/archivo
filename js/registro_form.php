<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Agenda Médica</title>
    <link rel="stylesheet" href="../css/style2.css">
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="../img/logo.png" alt="Logo Secretaria de Salud">
            <h1>Agenda Médica CAISES San Felipe</h1>
        </div>

        <form action="../js/registro_exit.php" method="POST" class="login-form">
            <h2>Crear Cuenta</h2>
			
            <label for="nomemp">Nombre completo:</label>
            <input type="text" id="nomemp" name="nomemp" placeholder="Anota tu nombre completo" required style="text-transform: uppercase;">
			
            <label for="rfc">RFC:</label>
            <input type="text" id="rfc" name="rfc" placeholder="Ingrese su RFC con homoclave" required maxlength="13" style="text-transform: uppercase;" autocomplete="username">

            <label for="pass">Contraseña:</label>
            <input type="password" id="pass" name="pass" placeholder="Ingrese su contraseña" required minlength="6">
			
			<label for="correo">Correo:</label>
            <input type="email" id="correo" name="correo" placeholder="Ingrese su correo" required>

			<label for="rol">Rol:</label>
			<select id="rol" name="rol" required>
				<option value="" disabled selected>Seleccione su rol</option>
				<option value="medico">Médico</option>
				<option value="admin">Administrativo</option>
			</select>

			<label for="depto">Departamento:</label>
			<select id="depto" name="depto" required>
				<option value="" disabled selected>Selecciona tu departamento</option>
			</select>

			<script>
				const rolSelect = document.getElementById("rol");
				const deptoSelect = document.getElementById("depto");

				// Lista completa de departamentos
				const departamentos = [
					"MODULO1","MODULO2","MODULO3","MODULO4","MODULO5","MODULO6",
					"MODULO7","MODULO8","MODULO9","MODULO10","MODULO11","MODULO12",
					"TAMIZ","NUTRICION","PSICOLOGIA","SALUDREPRODUCTIVA","CRONICO",
					"EPIDEMIOLOGIA","DENTAL","SERVICIOS AMIGABLES","ARCHIVO"
				];

				// Función para actualizar opciones según rol
				function actualizarDepartamentos(rol) {
					deptoSelect.innerHTML = '<option value="" disabled selected>Selecciona tu departamento</option>';

					if (rol === "medico") {
						departamentos.forEach(dep => {
							if (dep !== "ARCHIVO") {
								let opt = document.createElement("option");
								opt.value = dep;
								opt.textContent = dep;
								deptoSelect.appendChild(opt);
							}
						});
					} else if (rol === "admin") {
						let opt = document.createElement("option");
						opt.value = "ARCHIVO";
						opt.textContent = "ARCHIVO CLÍNICO";
						deptoSelect.appendChild(opt);
					}
				}

				// Evento al cambiar rol
				rolSelect.addEventListener("change", function() {
					actualizarDepartamentos(this.value);
				});
			</script>

            <button type="submit">Registrar</button>
			<br>
			<a href="../public/index.html">Regresar al inicio</a>
        </form>
		<p>2026 <a href="https://www.linkedin.com/in/skiel-mr/">@Skiel</a> Todos los derechos reservados.</p>
    </div>
</body>
</html>