<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Obtener listas de clientes y habitaciones disponibles
$clientes = $conn->query("SELECT id, nombres, apellidos FROM clientes ORDER BY nombres ASC");
$habitaciones = $conn->query("SELECT id, numero_habitacion FROM habitaciones WHERE estado='disponible' ORDER BY numero_habitacion ASC");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cliente_id = $_POST['cliente_id'];
    $habitacion_id = $_POST['habitacion_id'];
    $fecha_entrada = $_POST['fecha_entrada'];
    $fecha_salida = $_POST['fecha_salida'];
    $a_cuenta = $_POST['a_cuenta'];
    $metodo_pago = $_POST['metodo_pago'];
    $observaciones = $_POST['observaciones'];

    // ✅ Validar que la salida sea posterior a la entrada
    if (strtotime($fecha_salida) <= strtotime($fecha_entrada)) {
        $mensaje = "⚠️ La fecha y hora de salida deben ser posteriores a la de entrada.";
    } else {
        $sql = "INSERT INTO reservas (cliente_id, habitacion_id, fecha_entrada, fecha_salida, a_cuenta, metodo_pago, observaciones)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iissdss", $cliente_id, $habitacion_id, $fecha_entrada, $fecha_salida, $a_cuenta, $metodo_pago, $observaciones);

        if ($stmt->execute()) {
            // Cambiar estado de habitación a "limpieza" (reservada)
            $conn->query("UPDATE habitaciones SET estado='limpieza' WHERE id=$habitacion_id");
            $mensaje = "✅ Reserva registrada correctamente.";
        } else {
            $mensaje = "❌ Error al guardar la reserva: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Reserva</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<main class="formulario">
    <h2>📝 Registrar Reserva</h2>

    <?php if ($mensaje): ?>
        <p style="color: <?= str_contains($mensaje, '✅') ? 'lime' : 'red' ?>; font-weight: bold; text-align:center;">
            <?= $mensaje ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Cliente:</label>
        <select name="cliente_id" required>
            <option value="">Seleccione...</option>
            <?php while ($c = $clientes->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombres'] . ' ' . $c['apellidos']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Habitación:</label>
        <select name="habitacion_id" required>
            <option value="">Seleccione...</option>
            <?php while ($h = $habitaciones->fetch_assoc()): ?>
                <option value="<?= $h['id'] ?>">N° <?= htmlspecialchars($h['numero_habitacion']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Fecha de Entrada:</label>
        <input type="datetime-local" name="fecha_entrada" id="fecha_entrada" required>

        <label>Fecha de Salida:</label>
        <input type="datetime-local" name="fecha_salida" id="fecha_salida" required>

        <label>Método de Pago:</label>
        <select name="metodo_pago" required>
            <option value="">Seleccione...</option>
            <option value="efectivo">Efectivo</option>
            <option value="visa">Visa</option>
            <option value="yape">Yape</option>
            <option value="plin">Plin</option>
        </select>

        <label>Monto a Cuenta (S/):</label>
        <input type="number" name="a_cuenta" step="0.01" placeholder="0.00">

        <label>Observaciones:</label>
        <textarea name="observaciones" rows="3" placeholder="Ej: Pago parcial, llegada anticipada..."></textarea>

        <button type="submit" class="btn-guardar">💾 Guardar Reserva</button>
        <a href="ver_reservas.php" class="btn btn-volver">↩️ Volver</a>
    </form>
</main>

<?php include("../includes/footer.php"); ?>

<!-- ✅ Validación del lado del cliente -->
<script>
document.getElementById("fecha_entrada").addEventListener("change", function() {
    const entrada = this.value;
    const salidaInput = document.getElementById("fecha_salida");
    salidaInput.min = entrada;
});
</script>

</body>
</html>


