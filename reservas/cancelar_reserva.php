<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Validar ID de la reserva
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("ID de reserva no válido.");
}

// Obtener la habitación asociada a la reserva
$sql = "SELECT habitacion_id FROM reservas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Reserva no encontrada.");
}

$reserva = $result->fetch_assoc();
$habitacion_id = $reserva['habitacion_id'];

// Liberar la habitación (poner como disponible)
$update = $conn->prepare("UPDATE habitaciones SET estado = 'disponible' WHERE id = ?");
$update->bind_param("i", $habitacion_id);
$update->execute();

// Eliminar la reserva
$delete = $conn->prepare("DELETE FROM reservas WHERE id = ?");
$delete->bind_param("i", $id);

if ($delete->execute()) {
    header("Location: ver_reservas.php?msg=cancelada");
    exit();
} else {
    echo "❌ Error al cancelar la reserva.";
}
?>
