<?php
session_start();
include("../config/db.php");

$id = $_GET['id'] ?? 0;

// Si enviaron cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cantidad = $_POST['cantidad'];
    $precio   = $_POST['precio'];
    $metodo   = $_POST['metodo_pago'];
    $total    = $cantidad * $precio;

    $stmt = $conn->prepare("UPDATE productos SET cantidad=?, precio=?, total=?, metodo_pago=? WHERE id=?");
    $stmt->bind_param("iddsi", $cantidad, $precio, $total, $metodo, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: ver.php");
    exit();
}

// Cargar datos actuales
$stmt = $conn->prepare("SELECT * FROM productos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$venta = $res->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Venta de Producto</title>
</head>
<body>
    <h2>✏️ Editar Venta</h2>
    <form method="POST">
        <label>Cantidad:</label><br>
        <input type="number" name="cantidad" value="<?= $venta['cantidad'] ?>" required><br><br>

        <label>Precio Unitario:</label><br>
        <input type="number" step="0.01" name="precio" value="<?= $venta['precio'] ?>" required><br><br>

        <label>Método de Pago:</label><br>
        <select name="metodo_pago" required>
            <option value="efectivo" <?= $venta['metodo_pago']=="efectivo"?"selected":"" ?>>Efectivo</option>
            <option value="visa" <?= $venta['metodo_pago']=="visa"?"selected":"" ?>>Visa</option>
            <option value="yape" <?= $venta['metodo_pago']=="yape"?"selected":"" ?>>Yape</option>
            <option value="plin" <?= $venta['metodo_pago']=="plin"?"selected":"" ?>>Plin</option>
        </select><br><br>

        <button type="submit">💾 Guardar Cambios</button>
    </form>
    <p><a href="ver.php">⬅ Volver</a></p>
</body>
</html>
