<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Entrada de Expedientes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="header-logos">
        <img src="../img/logo.png" alt="Logo Secretaria de Salud">      
        <img src="../img/logo2.png" alt="Logo CAISES San Felipe">
        <h1 class="text-center mb-4">📥 Entrada de Expedientes</h1>
    </div>

    <div class="container mt-4">
        <!-- ÚNICO FORMULARIO -->
        <form method="POST" id="formEntrada">
            <div class="card mb-4">
                <div class="card-body">
                    <label for="noexp">Número de expediente:</label>
                    <input type="text" id="noexp" class="form-control" placeholder="Ingrese No. Exp y presione Enter">
                </div>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No. Exp</th>
                        <th>Nombre</th>
                        <th>Apellido Paterno</th>
                        <th>Apellido Materno</th>
                        <th>Dirección</th>
                        <th>Solicitante</th>
                        <th>RFC</th>
                        <th>Fecha Salida</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody id="tablaEntrada"></tbody>
            </table>

            <div class="card mt-4">
                <div class="card-body">
                    <label for="observaciones"><strong>Observaciones:</strong></label>
                    <textarea id="observaciones" name="observaciones" class="form-control" rows="4"></textarea>
                </div>
            </div>  

            <!-- Botones dentro del mismo form -->
            <button type="submit" name="confirmarEntrada" class="btn btn-success">Reingreso</button>
            <a href="../public/dashboard_admin.php" class="btn btn-primary btn-lg mx-2">✅ Regresar</a>
        </form>
    </div>

    <script>
    // Agregar expediente con Enter
    document.getElementById("noexp").addEventListener("keypress", function(e) {
        if (e.key === "Enter") {
            e.preventDefault();
            let noexp = this.value;
            fetch("../procesos/get_expent.php?noexp=" + noexp + "&modo=entrada")
                .then(res => res.json())
                .then(exp => {
                    if (exp) {
                        let tbody = document.getElementById("tablaEntrada");
                        let tr = document.createElement("tr");
                        tr.innerHTML = `
                            <td><input type="hidden" name="expedientes[]" value="${exp.noexp}">${exp.noexp}</td>
                            <td>${exp.nompac}</td>
                            <td>${exp.apeppac}</td>
                            <td>${exp.apempac}</td>
                            <td>${exp.direccion}</td>
                            <td>${exp.nomemp}</td>
                            <td>${exp.rfc}</td>
                            <td>${exp.fechasalida}</td>
                            <td><button type="button" class="btn btn-danger btn-sm quitar-exp">Quitar</button></td>
                        `;
                        tbody.appendChild(tr);
                        document.getElementById("noexp").value = "";
                    } else {
                        alert("⚠️ Expediente no encontrado o ya tiene entrada registrada.");
                    }
                });
        }
    });

    // Quitar expediente de la tabla
    document.getElementById("tablaEntrada").addEventListener("click", function(e) {
        if (e.target.classList.contains("quitar-exp")) {
            e.target.closest("tr").remove();
        }
    });
    </script>
</body>
</html>
