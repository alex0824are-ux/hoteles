<?php
include("../config/db.php");

if (!isset($_GET['id'])) {
    header("Location: ver.php");
    exit();
}

$id = (int) $_GET['id'];

// Obtener datos actuales
$stmt = $conn->prepare("SELECT * FROM stock WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();

if (!$producto) {
    echo "⚠️ Producto no encontrado.";
    exit();
}

// Procesar actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entrada_extra = (int) $_POST['entrada'];
    $salida_extra = (int) $_POST['salida'];
    $comentario = trim($_POST['comentario']);

    // Sumar a las cantidades existentes
    $nueva_entrada = $producto['entrada'] + $entrada_extra;
    $nueva_salida = $producto['salida'] + $salida_extra;

    $stmt = $conn->prepare("UPDATE stock SET entrada = ?, salida = ?, comentario = ? WHERE id = ?");
    $stmt->bind_param("iisi", $nueva_entrada, $nueva_salida, $comentario, $id);

    if ($stmt->execute()) {
        header("Location: ver.php");
        exit();
    } else {
        echo "❌ Error al actualizar: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <style>
        form { margin: 20px auto; width: 400px; display: flex; flex-direction: column; gap: 10px; }
        input, textarea, button { padding: 8px; }
    </style>
</head>
<body>
    <h2>✏️ Editar Producto: <?= $producto['nombre'] ?></h2>
    <p><strong>Entradas actuales:</strong> <?= $producto['entrada'] ?> | 
       <strong>Salidas actuales:</strong> <?= $producto['salida'] ?> | 
       <strong>Disponible:</strong> <?= $producto['entrada'] - $producto['salida'] ?></p>

    <form method="post">
        <label>➕ Agregar Entrada:</label>
        <input type="number" name="entrada" value="0" min="0">

        <label>➖ Agregar Salida:</label>
        <input type="number" name="salida" value="0" min="0">

        <label>📝 Comentario:</label>
        <textarea name="comentario"><?= $producto['comentario'] ?></textarea>

        <button type="submit">Actualizar</button>
    </form>
    <p><a href="ver.php">⬅ Volver</a></p>
</body>
</html>
