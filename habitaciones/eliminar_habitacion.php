<?php
include("../config/db.php");

if (!isset($_GET["id"])) {
    die("❌ ID no especificado.");
}

$id = $_GET["id"];

$sql = "DELETE FROM habitaciones WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: ver_habitaciones.php?mensaje=eliminado");
    exit;
} else {
    die("❌ Error al eliminar: " . $conn->error);
}
?>
