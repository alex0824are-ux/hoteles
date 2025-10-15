<?php
include("../config/db.php");

$id = $_GET["id"] ?? null;
if (!$id) { die("❌ ID no especificado."); }

$sql = "SELECT * FROM habitaciones WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$habitacion = $resultado->fetch_assoc();

if (!$habitacion) { die("❌ Habitación no encontrada."); }

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero_habitacion = $_POST["numero_habitacion"];
    $precio = $_POST["precio"];
    $metodo_pago = $_POST["metodo_pago"];
    $tiempo_horas = $_POST["tiempo_horas"];
    $estado = $_POST["estado"];
    $caracteristicas = $_POST["caracteristicas"];

    $sql_update = "UPDATE habitaciones 
                   SET numero_habitacion=?, precio=?, metodo_pago=?, tiempo_horas=?, estado=?, caracteristicas=?
                   WHERE id=?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("sdssssi", $numero_habitacion, $precio, $metodo_pago, $tiempo_horas, $estado, $caracteristicas, $id);

    if ($stmt->execute()) {
        $mensaje = "✅ Habitación actualizada correctamente.";
    } else {
        $mensaje = "❌ Error al actualizar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Habitación</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?> 

    <form method="post" class="formulario">
        <h2>✏️ Editar Habitación</h2>

        <label>Número de Habitación:</label>
        <input type="text" name="numero_habitacion" value="<?= htmlspecialchars($habitacion['numero_habitacion']) ?>" required>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($habitacion['precio']) ?>" required>

        <label>Método de Pago:</label>
        <select name="metodo_pago" required>
            <?php
            $metodos = ["efectivo", "visa", "yape", "plin"];
            foreach ($metodos as $m) {
                $sel = $habitacion["metodo_pago"] === $m ? "selected" : "";
                echo "<option value='$m' $sel>$m</option>";
            }
            ?>
        </select>

        <label>Tiempo (horas):</label>
        <input type="number" name="tiempo_horas" value="<?= htmlspecialchars($habitacion['tiempo_horas']) ?>" required>

        <label>Estado:</label>
        <select name="estado" required>
            <?php
            $estados = ["disponible", "ocupada", "limpieza"];
            foreach ($estados as $e) {
                $sel = $habitacion["estado"] === $e ? "selected" : "";
                echo "<option value='$e' $sel>$e</option>";
            }
            ?>
        </select>

        <label>Características:</label>
        <textarea name="caracteristicas" rows="3" required><?= htmlspecialchars($habitacion['caracteristicas']) ?></textarea>

        <button type="submit" class="btn btn-guardar">💾 Guardar Cambios</button>
        <a href="ver_habitaciones.php" class="btn btn-volver">↩️ Volver</a>
    </form>

    <p style="text-align:center; font-weight:bold;">
        <?= htmlspecialchars($mensaje) ?>
    </p>

    <?php include("../includes/footer.php"); ?>  
</body>
</html>
