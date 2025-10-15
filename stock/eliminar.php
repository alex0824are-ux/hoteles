<?php
include("../config/db.php");

if (!isset($_GET['id'])) {
    header("Location: ver.php");
    exit();
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM stock WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: ver.php");
    exit();
} else {
    echo "❌ Error al eliminar: " . $stmt->error;
}
?>
