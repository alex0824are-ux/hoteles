<?php
include("../config/db.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero_habitacion = $_POST["numero_habitacion"];
    $precio = $_POST["precio"];
    $metodo_pago = $_POST["metodo_pago"];
    $tiempo_horas = $_POST["tiempo_horas"];
    $estado = $_POST["estado"];
    $caracteristicas = $_POST["caracteristicas"];

    $sql = "INSERT INTO habitaciones (numero_habitacion, precio, metodo_pago, tiempo_horas, estado, caracteristicas)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdssss", $numero_habitacion, $precio, $metodo_pago, $tiempo_horas, $estado, $caracteristicas);

    if ($stmt->execute()) {
        $mensaje = "✅ Habitación agregada correctamente";
    } else {
        $mensaje = "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Habitación</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?> 

    <h2 style="text-align:center;">➕ Agregar Habitación</h2>

    <form method="post" class="formulario">
        <label>Número de Habitación:</label>
        <input type="text" name="numero_habitacion" required>

        <label>Precio (editable):</label>
        <input type="number" step="0.01" name="precio" required>

        <label>Método de Pago:</label>
        <select name="metodo_pago" required>
            <option value="efectivo">Efectivo</option>
            <option value="visa">Visa</option>
            <option value="yape">Yape</option>
            <option value="plin">Plin</option>
        </select>

        <label>Tiempo (horas):</label>
        <input type="number" name="tiempo_horas" required>

        <label>Estado:</label>
        <select name="estado" required>
            <option value="disponible">Disponible</option>
            <option value="ocupada">Ocupada</option>
            <option value="limpieza">Limpieza</option>
        </select>

        <label>Características:</label>
        <textarea name="caracteristicas" rows="3" placeholder="Ejemplo: TV, Netflix, Mesa, Sillas" required></textarea>

        <button type="submit" class="btn btn-guardar">💾 Guardar</button>
        <a href="ver_habitaciones.php" class="btn btn-volver">📋 Ver Habitaciones</a>
    </form>

    <p style="text-align:center; font-weight:bold;">
        <?= htmlspecialchars($mensaje) ?>
    </p>

    <?php include("../includes/footer.php"); ?>  
</body>
</html>




