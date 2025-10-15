<?php
include("../config/db.php");

// Obtener todos los productos del stock
$result = $conn->query("SELECT * FROM stock ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de Stock</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?>  

    <div class="formulario">
        <h2>📦 Inventario de Stock</h2>

        <div class="acciones">
            <a href="agregar.php" class="btn btn-agregar">➕ Agregar Producto</a>
        </div>

        <table class="tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Disponible</th>
                    <th>Comentario</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= $row['entrada'] ?></td>
                        <td><?= $row['salida'] ?></td>
                        <td><?= ($row['entrada'] - $row['salida']) ?></td>
                        <td><?= htmlspecialchars($row['comentario']) ?></td>
                        <td><?= $row['fecha'] ?></td>
                        <td>
                            <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-editar">✏️ Editar</a>
                            <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-eliminar" onclick="return confirm('¿Eliminar este producto?')">🗑 Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8">No hay productos en stock.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php include("../includes/footer.php"); ?>  
</body>
</html>




