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

$sql = "DELETE FROM cliente_habitacion WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ver.php");
exit();
