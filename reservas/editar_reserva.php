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

// Obtener datos actuales
$sql = "SELECT * FROM reservas WHERE id = $id";
$res = $conn->query($sql);
if (!$res || $res->num_rows == 0) {
    echo "Reserva no encontrada.";
    exit();
}
$reserva = $res->fetch_assoc();

// Actualizar reserva
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha_entrada = $_POST['fecha_entrada'];
    $fecha_salida = $_POST['fecha_salida'];
    $a_cuenta = floatval($_POST['a_cuenta']);

    $stmt = $conn->prepare("UPDATE reservas SET fecha_entrada=?, fecha_salida=?, a_cuenta=? WHERE id=?");
    $stmt->bind_param("ssdi", $fecha_entrada, $fecha_salida, $a_cuenta, $id);

    if ($stmt->execute()) {
        header("Location: ver_reservas.php?msg=editada");
        exit();
    } else {
        echo "Error al actualizar reserva.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Reserva</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include("../includes/header.php"); ?>
<?php include("../includes/navbar.php"); ?>

<main class="contenido-principal">
    <h2>Editar Reserva</h2>

    <form method="post">
        <label>Fecha Entrada:</label>
        <input type="datetime-local" name="fecha_entrada" required value="<?= date('Y-m-d\TH:i', strtotime($reserva['fecha_entrada'])) ?>">

        <label>Fecha Salida:</label>
        <input type="datetime-local" name="fecha_salida" required value="<?= date('Y-m-d\TH:i', strtotime($reserva['fecha_salida'])) ?>">

        <label>A Cuenta (S/):</label>
        <input type="number" step="0.01" name="a_cuenta" required value="<?= htmlspecialchars($reserva['a_cuenta']) ?>">

        <button type="submit">Guardar Cambios</button>
        <a href="ver_reservas.php">Cancelar</a>
    </form>
</main>

<?php include("../includes/footer.php"); ?>
</body>
</html>
