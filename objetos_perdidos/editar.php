<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Verificar si viene el ID
if (!isset($_GET['id'])) {
    header("Location: ver.php");
    exit();
}

$id = (int) $_GET['id'];

// Obtener datos del objeto
$stmt = $conn->prepare("SELECT * FROM objetos_perdidos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$objeto = $result->fetch_assoc();
$stmt->close();

if (!$objeto) {
    $_SESSION['mensaje'] = "❌ Objeto no encontrado.";
    header("Location: ver.php");
    exit();
}

// Guardar cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descripcion   = $_POST['descripcion'];
    $entregado     = isset($_POST['entregado']) ? 1 : 0;
    $observaciones = $_POST['observaciones'];

    $stmt = $conn->prepare("UPDATE objetos_perdidos 
                            SET descripcion=?, entregado=?, observaciones=? 
                            WHERE id=?");
    $stmt->bind_param("sisi", $descripcion, $entregado, $observaciones, $id);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "✅ Registro actualizado correctamente.";
    } else {
        $_SESSION['mensaje'] = "❌ Error al actualizar.";
    }
    $stmt->close();

    header("Location: ver.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Objeto Perdido</title>
</head>
<body>
    <h2>✏️ Editar Objeto Perdido</h2>

    <form method="post">
        <label>Descripción:</label><br>
        <textarea name="descripcion" rows="3" cols="40" required><?= htmlspecialchars($objeto['descripcion']) ?></textarea>
        <br><br>

        <label>
            <input type="checkbox" name="entregado" <?= $objeto['entregado'] ? 'checked' : '' ?>>
            ✅ ¿Entregado?
        </label>
        <br><br>

        <label>Observaciones:</label><br>
        <textarea name="observaciones" rows="3" cols="40"><?= htmlspecialchars($objeto['observaciones']) ?></textarea>
        <br><br>

        <button type="submit">💾 Guardar Cambios</button>
        <a href="ver.php">⬅ Volver</a>
    </form>
</body>
</html>
