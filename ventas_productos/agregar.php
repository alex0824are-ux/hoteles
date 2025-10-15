<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_stock    = $_POST['id_stock'];
    $cantidad    = $_POST['cantidad'];
    $precio      = $_POST['precio'];
    $metodo_pago = $_POST['metodo_pago'];
    $total       = $cantidad * $precio;

    // 1. Insertar la venta en productos
    $sql = "INSERT INTO productos (id_stock, cantidad, precio, metodo_pago, total, creado_at)
            VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iidsd", $id_stock, $cantidad, $precio, $metodo_pago, $total);
    $stmt->execute();
    $stmt->close();

    // 2. Actualizar stock (incrementar salida)
    $sql2 = "UPDATE stock SET salida = salida + ? WHERE id = ?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("ii", $cantidad, $id_stock);
    $stmt2->execute();
    $stmt2->close();

    header("Location: ver.php");
    exit();
}

// Obtener productos del stock
$sql_stock = "SELECT id, nombre, (entrada - salida) AS disponible FROM stock";
$res_stock = $conn->query($sql_stock);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Venta de Producto</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?>  

    <div class="formulario">
        <h2>➕ Nueva Venta de Producto</h2>
        <form method="POST">
            <div>
                <label>Producto:</label>
                <select name="id_stock" required>
                    <option value="">-- Seleccione --</option>
                    <?php while ($row = $res_stock->fetch_assoc()) { ?>
                        <option value="<?= $row['id'] ?>">
                            <?= $row['nombre'] ?> (Disponible: <?= $row['disponible'] ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label>Cantidad:</label>
                <input type="number" name="cantidad" min="1" required>
            </div>

            <div>
                <label>Precio Unitario:</label>
                <input type="number" name="precio" step="0.01" required>
            </div>

            <div>
                <label>Método de Pago:</label>
                <select name="metodo_pago" required>
                    <option value="efectivo">Efectivo</option>
                    <option value="visa">Visa</option>
                    <option value="yape">Yape</option>
                    <option value="plin">Plin</option>
                </select>
            </div>

            <button type="submit">💾 Registrar Venta</button>
        </form>

        <div class="acciones">
            <a href="ver.php" class="btn btn-volver">📦 Ver Ventas de Productos</a>
        </div>
    </div>

    <?php include("../includes/footer.php"); ?>  
</body>
</html>







