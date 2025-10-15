<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "ID de reserva no válido.";
    exit();
}

// 🔹 Obtener datos de la reserva
$sql = "SELECT r.*, c.nombres, c.apellidos, h.numero_habitacion 
        FROM reservas r
        INNER JOIN clientes c ON r.cliente_id = c.id
        INNER JOIN habitaciones h ON r.habitacion_id = h.id
        WHERE r.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || $res->num_rows == 0) {
    echo "Reserva no encontrada.";
    exit();
}

$reserva = $res->fetch_assoc();

// 🔹 Procesar confirmación con método de pago
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $metodo_pago = $_POST['metodo_pago'];

    $insert = $conn->prepare("
        INSERT INTO cliente_habitacion 
        (cliente_id, habitacion_id, fecha_inicio, fecha_fin, precio, metodo_pago, estado)
        VALUES (?, ?, ?, ?, ?, ?, 'ocupada')
    ");

    // ✅ Usar las fechas reales de la reserva
    $fecha_inicio = $reserva['fecha_entrada'];
    $fecha_fin = $reserva['fecha_salida'];
    $precio = floatval($reserva['a_cuenta']);

    $insert->bind_param(
        "iissds",
        $reserva['cliente_id'],
        $reserva['habitacion_id'],
        $fecha_inicio,
        $fecha_fin,
        $precio,
        $metodo_pago
    );

    if ($insert->execute()) {
        // 🔹 Actualizar habitación
        $conn->query("UPDATE habitaciones SET estado = 'ocupada' WHERE id = {$reserva['habitacion_id']}");

        // 🔹 Eliminar reserva original
        $conn->query("DELETE FROM reservas WHERE id = $id");

        // 🔹 Redirigir al listado principal
        header("Location: ../clientes_habitaciones/ver.php?msg=confirmada");
        exit();
    } else {
        $error = "❌ Error al confirmar reserva: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Reserva</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<main class="formulario">
    <h2>Confirmar Reserva</h2>

    <?php if (!empty($error)): ?>
        <p style="color:red; text-align:center;"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
        <p><strong>Cliente:</strong> <?= htmlspecialchars($reserva['nombres'] . " " . $reserva['apellidos']) ?></p>
        <p><strong>Habitación:</strong> <?= htmlspecialchars($reserva['numero_habitacion']) ?></p>
        <p><strong>Fecha Entrada:</strong> <?= date("d/m/Y H:i", strtotime($reserva['fecha_entrada'])) ?></p>
        <p><strong>Fecha Salida:</strong> <?= date("d/m/Y H:i", strtotime($reserva['fecha_salida'])) ?></p>
        <p><strong>Monto A Cuenta:</strong> S/ <?= number_format($reserva['a_cuenta'], 2) ?></p>

        <label>Método de Pago:</label>
        <select name="metodo_pago" required>
            <option value="">Seleccione...</option>
            <option value="efectivo">Efectivo</option>
            <option value="yape">Yape</option>
            <option value="plin">Plin</option>
            <option value="visa">Visa</option>
        </select>

        <button type="submit" class="btn-guardar">✅ Confirmar Reserva</button>
        <a href="ver_reservas.php" class="btn-volver">↩️ Cancelar</a>
    </form>
</main>

<?php include("../includes/footer.php"); ?>
</body>
</html>




