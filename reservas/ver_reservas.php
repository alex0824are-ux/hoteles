<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

$mensaje = "";

// Confirmar reserva → pasa a ocupada
if (isset($_GET['confirmar'])) {
    $id = intval($_GET['confirmar']);
    $res = $conn->query("SELECT habitacion_id FROM reservas WHERE id=$id");
    if ($res && $row = $res->fetch_assoc()) {
        $habitacion_id = $row['habitacion_id'];
        $conn->query("UPDATE habitaciones SET estado='ocupada' WHERE id=$habitacion_id");
        $conn->query("UPDATE reservas SET estado='confirmada' WHERE id=$id");
        $mensaje = "✅ Reserva confirmada correctamente.";
    }
}

// Cancelar reserva → vuelve a disponible
if (isset($_GET['cancelar'])) {
    $id = intval($_GET['cancelar']);
    $res = $conn->query("SELECT habitacion_id FROM reservas WHERE id=$id");
    if ($res && $row = $res->fetch_assoc()) {
        $habitacion_id = $row['habitacion_id'];
        $conn->query("UPDATE habitaciones SET estado='disponible' WHERE id=$habitacion_id");
        $conn->query("UPDATE reservas SET estado='cancelada' WHERE id=$id");
        $mensaje = "⚠️ Reserva cancelada y habitación liberada.";
    }
}

// Obtener reservas
$sql = "SELECT r.*, c.nombres, c.apellidos, h.numero_habitacion 
        FROM reservas r
        INNER JOIN clientes c ON r.cliente_id = c.id
        INNER JOIN habitaciones h ON r.habitacion_id = h.id
        ORDER BY r.fecha_reserva DESC";
$reservas = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservas - Hotel Thiana</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<main class="contenido-principal">
    <h2>Lista de Reservas</h2>

    <?php if ($mensaje): ?>
        <p><?= $mensaje ?></p>
    <?php endif; ?>

    <table class="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Habitación</th>
                <th>Fecha Entrada</th>
                <th>Fecha Salida</th>
                <th>A Cuenta (S/)</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($reservas && $reservas->num_rows > 0): ?>
                <?php while ($row = $reservas->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nombres'] . " " . $row['apellidos']) ?></td>
                        <td><?= htmlspecialchars($row['numero_habitacion']) ?></td>
                        <td><?= date("d/m/Y H:i", strtotime($row['fecha_entrada'])) ?></td>
                        <td><?= date("d/m/Y H:i", strtotime($row['fecha_salida'])) ?></td>
                        <td><?= number_format($row['a_cuenta'], 2) ?></td>
                        <td><?= ucfirst($row['estado']) ?></td>
                        <td>
                            <?php if ($row['estado'] == 'pendiente'): ?>
                                <a href="confirmar_reserva.php?id=<?= $row['id'] ?>" class="btn-confirmar">Confirmar</a>
                                <a href="?cancelar=<?= $row['id'] ?>" onclick="return confirm('¿Cancelar esta reserva?')">Cancelar</a> |
                                <a href="editar_reserva.php?id=<?= $row['id'] ?>">Editar</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8">No hay reservas registradas.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div>
 <a href="agregar_reserva.php" class="btn btn-editar">➕ Nueva Reserva</a>
 <a href="../clientes_habitaciones/ver.php" class="btn btn-volver">↩️ Volver a Habitaciones</a>

    </div>
</main>

<?php include("../includes/footer.php"); ?>
</body>
</html>
