<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    // 1. Obtener datos de la venta
    $stmt = $conn->prepare("SELECT id_stock, cantidad FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $venta = $result->fetch_assoc();
    $stmt->close();

    if ($venta) {
        $id_stock = $venta['id_stock'];
        $cantidad = $venta['cantidad'];

        // 2. Revertir la salida en stock
        $stmt = $conn->prepare("UPDATE stock SET salida = GREATEST(salida - ?, 0) WHERE id = ?");
        $stmt->bind_param("ii", $cantidad, $id_stock);
        $stmt->execute();
        $stmt->close();

        // 3. Eliminar la venta
        $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $_SESSION['mensaje'] = "✅ Venta eliminada y stock actualizado correctamente.";
    } else {
        $_SESSION['mensaje'] = "⚠️ Venta no encontrada.";
    }
} else {
    $_SESSION['mensaje'] = "⚠️ No se indicó el ID de la venta.";
}

header("Location: ver.php");
exit();




