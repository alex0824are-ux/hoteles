<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Buscar el último ID de la tabla productos
$sql = "SELECT MAX(id) AS ultimo_id FROM productos";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$ultimo_id = $row['ultimo_id'] ?? 0;

// Insertar en cierres_productos
$stmt = $conn->prepare("INSERT INTO cierres_productos (ultimo_id_producto) VALUES (?)");
$stmt->bind_param("i", $ultimo_id);
$stmt->execute();
$stmt->close();

// Guardar en sesión para usar de inmediato
$_SESSION['ultimo_id_cierre_productos'] = $ultimo_id;
$_SESSION['mensaje'] = "✅ Caja cerrada correctamente. Todas las ventas hasta el ID $ultimo_id fueron guardadas.";

header("Location: ver.php");
exit();

