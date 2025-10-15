<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Asegurar que recibimos el id por POST
if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    // Eliminar objeto perdido por su id
    $stmt = $conn->prepare("DELETE FROM objetos_perdidos WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "🗑 Objeto eliminado correctamente.";
    } else {
        $_SESSION['mensaje'] = "❌ Error al eliminar el objeto.";
    }
    $stmt->close();
}

header("Location: ver.php");
exit();
