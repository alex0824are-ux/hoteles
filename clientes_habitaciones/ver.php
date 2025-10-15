<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// 🔹 Consulta de habitaciones ocupadas
$sql = "SELECT 
            ch.id AS id_relacion,
            h.id AS habitacion_id,
            h.numero_habitacion,
            ch.metodo_pago,
            c.nombres,
            c.apellidos,
            c.dni,
            ch.fecha_inicio,
            ch.fecha_fin,
            ch.estado
        FROM cliente_habitacion ch
        INNER JOIN habitaciones h ON ch.habitacion_id = h.id
        INNER JOIN clientes c ON ch.cliente_id = c.id
        WHERE ch.estado = 'ocupada'
        ORDER BY ch.fecha_inicio DESC";

$result = $conn->query($sql);

// 🔹 Configuración del hotel
$configFile = __DIR__ . '/../configuracion/config.json';
$config = json_decode(file_get_contents($configFile), true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($config['nombre_hotel']) ?> - Habitaciones</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include("../includes/header.php"); ?>  
<?php include("../includes/navbar.php"); ?>  

<main class="formulario">
    <h2>🏨 Habitaciones Ocupadas</h2>

    <div class="tabla-wrapper">
        <table class="tabla">
            <thead>
                <tr>
                    <th>N° HABITACIÓN</th>
                    <th>CLIENTE</th>
                    <th>DNI</th>
                    <th>HORA DE ENTRADA</th>
                    <th>HORA DE SALIDA</th>
                    <th>MÉTODO DE PAGO</th>
                    <th>ESTADO</th>
                    <th>BOLETA</th>
                    <th>ACCIÓN</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['numero_habitacion']) ?></td>
                        <td><?= htmlspecialchars($row['nombres'] . ' ' . $row['apellidos']) ?></td>
                        <td><?= htmlspecialchars($row['dni']) ?></td>
                        <td><?= htmlspecialchars($row['fecha_inicio']) ?></td>
                        <td><?= htmlspecialchars($row['fecha_fin']) ?></td>
                        <td>
                            <span class="pago <?= strtolower($row['metodo_pago']) ?>">
                                <?= htmlspecialchars(ucfirst($row['metodo_pago'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($row['estado'] === 'ocupada'): ?>
                                <span class="estado ocupada">Ocupada</span>
                            <?php elseif ($row['estado'] === 'limpieza'): ?>
                                <span class="estado limpieza">Limpieza</span>
                            <?php elseif ($row['estado'] === 'finalizada'): ?>
                                <span class="estado finalizada">Finalizada</span>
                            <?php else: ?>
                                <span class="estado"><?= htmlspecialchars($row['estado']) ?></span>
                            <?php endif; ?>
                        </td>

                        <!-- 🔹 Columna BOLETA -->
                        <td style="text-align:center;">
                            <?php if (in_array(strtolower($row['metodo_pago']), ['visa', 'yape'])): ?>
                                <button class="btn-boleta" onclick="emitirBoleta(<?= $row['habitacion_id'] ?>)">🧾 Boleta</button>
                            <?php else: ?>
                                <span style="color:#999;">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- 🔹 Columna ACCIÓN -->
                        <td style="text-align:center;">
                            <?php if (in_array($row['estado'], ['ocupada', 'finalizada', 'limpieza'])): ?>
                                <button class="btn-disponible" onclick="marcarDisponible(<?= $row['habitacion_id'] ?>, this)">Disponible</button>
                            <?php else: ?>
                                <span style="color:#999;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" style="text-align:center;">No hay habitaciones ocupadas actualmente.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script>
function marcarDisponible(id, boton) {
    if (confirm("¿Marcar esta habitación como disponible?")) {
        const formData = new FormData();
        formData.append("habitacion_id", id);

        fetch("update_estado.php", {
            method: "POST",
            body: formData
        })
        .then(r => r.text())
        .then(res => {
            if (res.trim() === "ok") {
                alert("✅ Habitación marcada como disponible.");
                boton.closest("tr").remove();
            } else {
                alert("⚠️ No se pudo actualizar el estado. Respuesta: " + res);
            }
        })
        .catch(() => alert("⚠️ Error de conexión con el servidor."));
    }
}

function emitirBoleta(habitacionId) {
    window.location.href = "boleta.php?habitacion_id=" + habitacionId;
}
</script>





























