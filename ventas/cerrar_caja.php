<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Buscar el último ID registrado en cliente_habitacion
$res = $conn->query("SELECT MAX(id) AS ultimo_id FROM cliente_habitacion");
$row = $res->fetch_assoc();
$ultimo_id = $row['ultimo_id'] ?? 0;

// Guardar el cierre en la tabla cierres_habitaciones
$stmt = $conn->prepare("INSERT INTO cierres_habitaciones (ultimo_id_venta) VALUES (?)");
$stmt->bind_param("i", $ultimo_id);
$stmt->execute();
$stmt->close();

// Reiniciar totales en sesión
$_SESSION['totales'] = [
    'efectivo' => 0,
    'visa'     => 0,
    'yape'     => 0,
    'plin'     => 0,
    'total'    => 0
];

// Guardar el último ID en sesión
$_SESSION['ultimo_id_cierre'] = $ultimo_id;

// Mensaje de confirmación
$_SESSION['mensaje'] = "✅ Caja de habitaciones cerrada correctamente.";

// Redirigir a ver.php
header("Location: ver.php");
exit();





