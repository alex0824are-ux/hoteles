<?php
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $entrada = (int) $_POST['entrada'];
    $salida = (int) $_POST['salida'];
    $comentario = trim($_POST['comentario']);

    if (!empty($nombre)) {
        $stmt = $conn->prepare("INSERT INTO stock (nombre, entrada, salida, comentario) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siis", $nombre, $entrada, $salida, $comentario);

        if ($stmt->execute()) {
            header("Location: ver.php");
            exit();
        } else {
            echo "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "⚠️ El nombre del producto es obligatorio";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto al Stock</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?>  

    <div class="formulario">
        <h2>➕ Agregar Producto al Stock</h2>
        <form method="post" action="" class="formulario-stock">
            <label for="nombre">Nombre del producto:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="entrada">Cantidad entrada:</label>
            <input type="number" id="entrada" name="entrada" value="0" required>

            <label for="salida">Cantidad salida:</label>
            <input type="number" id="salida" name="salida" value="0" required>

            <label for="comentario">Comentario:</label>
            <textarea id="comentario" name="comentario" placeholder="Opcional"></textarea>

            <button type="submit" class="btn-guardar">💾 Guardar</button>
        </form>

        <div class="acciones">
            <a href="ver.php" class=" btn btn-volver">⬅ Volver al listado</a>
        </div>
    </div>

    <?php include("../includes/footer.php"); ?>  
</body>
</html>




