<?php
include("../procesos/authsk.php");   // session_start ya está aquí
include("../config/conexion.php");   // ahora define $conn

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // depto viene de sesión o variable definida en authsk.php
    $depto       = $_SESSION['depto'] ?? $deptoUsuario ?? ''; 
    $noexp       = $_POST['noexp'] ?? '';
    $fechacita   = $_POST['fechacita'] ?? '';
    $horacita    = $_POST['horacita'] ?? '';
    $diagnostico = $_POST['diagnostico'] ?? '';

    if (!$conn) {
        die("❌ Error: conexión no inicializada.");
    }

	$rfc = $_SESSION['rfc'] ?? $rfcUsuario ?? '';

	$sql = "INSERT INTO cita (rfc, depto, noexp, fechacita, horacita, diagnostico, estado) 
			VALUES (:rfc, :depto, :noexp, :fechacita, :horacita, :diagnostico, 'PENDIENTE')";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':rfc', strtoupper($rfc));
	$stmt->bindParam(':depto', strtoupper($depto));
	$stmt->bindParam(':noexp', $noexp);
	$stmt->bindParam(':fechacita', $fechacita);
	$stmt->bindParam(':horacita', $horacita);
	$stmt->bindParam(':diagnostico', strtoupper($diagnostico));
	$stmt->execute();

    include("../procesos/get_qr.php");

    echo "<div class='alert alert-success mt-3'>✅ Cita registrada y QR generado.</div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agenda Médica</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FullCalendar -->
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
</head>
	<body>
	<div class="header-logos">
        <img src="../img/logo.png" alt="Logo Secretaria de Salud">
        <img src="../img/logo2.png" alt="Logo CAISES San Felipe">
    </div>
	<h1 class="text-center mb-4">📊 Agenda - CAISES San Felipe</h1>
	<div class="container mt-4">
  		<div id="calendar"></div>
	</div>
	<p>2026 <a href="https://www.linkedin.com/in/skiel-mr/">@Skiel</a> Todos los derechos reservados.</p>
	<footer class="user-info">
	    <p style="display:inline; margin:0; padding-right:10px;">
        <strong>Usuario en sesión RFC: </strong><?php echo htmlspecialchars($rfcUsuario); ?></p>
		<strong> | Módulo: </strong><?php echo htmlspecialchars($deptoUsuario); ?>
		<form action="../js/logout.php" method="post" style="margin-top:5px;">
			<button type="submit" align="right">🔒 Cerrar sesión</button>
		</form>
	</footer>

<!-- Modal -->
<div class="modal fade" id="modalCita" tabindex="-1">
  <div class="modal-dialog">
	<form id="formCita" method="post" action="" class="modal-content">
	  <div class="modal-header">
		<h5 class="modal-title">Formulario de Cita</h5>
	  </div>
	  <div class="modal-body">
		<label>Fecha: <span id="fechaSeleccionada"></span></label><br>
		<!-- Campo oculto para enviar la fecha -->
		<input type="hidden" id="fechacita" name="fechacita">

		<label>Horario:</label>
		<select id="hora" name="horacita" class="form-control"></select><br>

		<label>Expediente:</label>
		<div class="input-group mb-3">
		  <input type="text" id="expediente" name="noexp" class="form-control">
		  <button type="button" id="btnBuscarExp" class="btn btn-info">Buscar</button>
		</div>

		<div id="datosPaciente">
		  <label>Nombre: <span id="nombre"></span></label><br>
		  <label>Dirección: <span id="direccion"></span></label><br>
		  <label>Teléfono: <span id="telefono"></span></label>
		</div>
	  </div>

	  <label>Diagnóstico:</label>
	  <div class="mb-3">
		<input type="text" id="diagnostico" name="diagnostico" class="form-control" style="text-transform: uppercase;">
	  </div>

	  <div class="modal-footer">
		<button type="submit" class="btn btn-primary">Guardar</button>
		<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
	  </div>
	</form>
  </div>
</div>

<!-- Modal Detalle de Cita -->
<div class="modal fade" id="modalDetalleCita" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detalle de Cita</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Paciente:</strong> <span id="detallePaciente"></span></p>
        <p><strong>Diagnóstico:</strong> <span id="detalleDiagnostico"></span></p>
        <p><strong>Estado:</strong> <span id="detalleEstado"></span></p>
        <p><strong>RFC Usuario:</strong> <span id="detalleRFC"></span></p>
        <p><strong>Módulo:</strong> <span id="detalleDepto"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

	<style>
	  .header-logos {
		display: flex;              /* coloca los logos en fila */
		justify-content: center;    /* centra horizontalmente */
		align-items: center;        /* alinea verticalmente */
		gap: 20px;                  /* espacio entre logos */
		margin: 15px 0;             /* margen arriba y abajo */
	  }

	  .header-logos img {
		height: 80px;               /* altura uniforme */
		width: auto;                /* mantiene proporci贸n */
	  }
	</style>
<!-- Scripts Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
	document.addEventListener('DOMContentLoaded', function() {
	  var calendarEl = document.getElementById('calendar');
	  var calendar = new FullCalendar.Calendar(calendarEl, {
		initialView: 'dayGridMonth',
		locale: 'es',
		height: 'auto',
		headerToolbar: {
		  left: 'prev,next today',
		  center: 'title',
		  right: 'dayGridMonth,timeGridWeek,timeGridDay'
		},
		buttonText: {
		  today: 'Hoy',
		  month: 'Mes',
		  week: 'Semana',
		  day: 'Día',
		  list: 'Lista'
		},
		events: '../js/citas.php',

		// 🔹 Pintar sábados y domingos de azul
		dayCellDidMount: function(info) {
		  let day = info.date.getDay(); // 0=Domingo, 6=Sábado
		  if(day === 0 || day === 6) {
			info.el.style.backgroundColor = '#cce5ff'; // azul claro
		  }
		},
			dateClick: function(info) {
			  let day = info.date.getDay();
			  if(day === 0 || day === 6) {
				alert("No se pueden agendar citas en fines de semana.");
				return;
			  }

			  let fechaSolo = info.dateStr.split("T")[0]; 
			  document.getElementById('fechaSeleccionada').innerText = fechaSolo;

			  // 🔹 Guardar la fecha en el input oculto
			  document.getElementById('fechacita').value = fechaSolo;

			  // Generar horarios y limpiar selección
			  generarHorarios();
			  document.getElementById('hora').value = "";

			  var modal = new bootstrap.Modal(document.getElementById('modalCita'));
			  modal.show();
			},
			 eventClick: function(info) {
		  // Extraer datos del evento
		  let paciente = info.event.title;
		  let diagnostico = info.event.extendedProps.diagnostico;
		  let estado = info.event.extendedProps.estado;
		  let rfc = info.event.extendedProps.rfc;
		  let depto = info.event.extendedProps.depto;

		  // Pasar datos al modal
		  document.getElementById("detallePaciente").innerText = paciente;
		  document.getElementById("detalleDiagnostico").innerText = diagnostico;
		  document.getElementById("detalleEstado").innerText = estado;
		  document.getElementById("detalleRFC").innerText = rfc;
		  document.getElementById("detalleDepto").innerText = depto;

		  // Mostrar modal
		  var modal = new bootstrap.Modal(document.getElementById('modalDetalleCita'));
		  modal.show();
		}
	  });
	  calendar.render();
	});

	function generarHorarios() {
	  let select = document.getElementById('hora');
	  select.innerHTML = "";
	  let hora = 8, minuto = 0;
	  while(hora < 14 || (hora === 13 && minuto <= 40)) {
		let h = hora.toString().padStart(2,'0') + ":" + minuto.toString().padStart(2,'0');
		let option = document.createElement('option');
		option.value = h;
		option.text = h;
		select.add(option);
		minuto += 20;
		if(minuto >= 60) { minuto = 0; hora++; }
	  }
	}
	document.getElementById("btnBuscarExp").addEventListener("click", function() {
	  let noexp = document.getElementById("expediente").value;
	  if(noexp.trim() === "") {
		alert("Ingrese un número de expediente.");
		return;
	  }

	  fetch("../procesos/buscar_paciente.php?noexp=" + encodeURIComponent(noexp))
		.then(res => res.json())
		.then(data => {
		  if(data && data.nompac) {
			document.getElementById("nombre").innerText = data.nompac + " " + data.apeppac + " " + data.apempac;
			document.getElementById("direccion").innerText = data.calpac + " " + data.nupac + ", " + data.colpac + ", " + data.munpac + ", " + data.estpac;
			document.getElementById("telefono").innerText = data.telpac;
		  } else {
			alert("No se encontró el expediente.");
		  }
		})
		.catch(err => {
		  console.error(err);
		  alert("Error al consultar expediente.");
		});
	});

	// Evento para limpiar el modal
	function limpiarModal() {
	  document.getElementById('expediente').value = "";
	  document.getElementById('hora').value = "";
	  document.getElementById('nombre').innerText = "";
	  document.getElementById('direccion').innerText = "";
	  document.getElementById('telefono').innerText = "";
	  document.getElementById('fechaSeleccionada').innerText = "";
	  document.getElementById('diagnostico').value = "";
	}
	
	// Evento de Bootstrap: cuando el modal se oculta
	document.getElementById('modalCita').addEventListener('hidden.bs.modal', function () {
	  limpiarModal();
	});
</script>
</body>
</html>