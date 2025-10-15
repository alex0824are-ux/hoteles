<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

if (!isset($_GET['id'])) {
    die("ID de venta no especificado.");
}

$id = intval($_GET['id']);

// Obtener datos actuales de la venta
$sql = "SELECT * FROM cliente_habitacion WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Venta no encontrada.");
}

$venta = $result->fetch_assoc();

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $precio = $_POST['precio'];
    $metodo_pago = $_POST['metodo_pago'];

    $sql_update = "UPDATE cliente_habitacion SET precio = ?, metodo_pago = ? WHERE id = ?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("dsi", $precio, $metodo_pago, $id);
    $stmt->execute();

    header("Location: ver.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Venta</title>
</head>
<body>
    <h2>Editar Venta</h2>
    <form method="POST">
        <label>Precio:</label>
        <input type="number" name="precio" value="<?= $venta['precio'] ?>" step="0.01" required><br><br>

        <label>Método de Pago:</label>
        <select name="metodo_pago" required>
            <option value="efectivo" <?= $venta['metodo_pago']=="efectivo"?"selected":"" ?>>Efectivo</option>
            <option value="visa" <?= $venta['metodo_pago']=="visa"?"selected":"" ?>>Visa</option>
            <option value="yape" <?= $venta['metodo_pago']=="yape"?"selected":"" ?>>Yape</option>
            <option value="plin" <?= $venta['metodo_pago']=="plin"?"selected":"" ?>>Plin</option>
        </select><br><br>

        <button type="submit">Guardar Cambios</button>
    </form>
    <p><a href="ver.php">⬅ Volver</a></p>
</body>
</html>
