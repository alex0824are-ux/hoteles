<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Consultar objetos perdidos con cliente (si existe)
$sql = "SELECT 
            op.id AS objeto_id, 
            op.descripcion, 
            op.fecha_hallazgo, 
            op.entregado, 
            op.observaciones,
            c.nombres, 
            c.apellidos, 
            c.dni
        FROM objetos_perdidos op
        LEFT JOIN clientes c ON op.cliente_id = c.id
        ORDER BY op.fecha_hallazgo DESC";
$result = $conn->query($sql);

$objetos = [];
while ($row = $result->fetch_assoc()) {
    $objetos[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Objetos Perdidos</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>
    <?php include("../includes/navbar.php"); ?>

    <div class="formulario">
        <h2>📦 Objetos Perdidos</h2>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="msg"><?= $_SESSION['mensaje']; ?></div>
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <table class="tabla">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>DNI</th>
                    <th>Descripción</th>
                    <th>Fecha Hallazgo</th>
                    <th>Entregado</th>
                    <th>Observaciones</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($objetos) > 0): ?>
                <?php $n=1; foreach ($objetos as $row): ?>
                    <tr>
                        <td><?= $n++ ?></td>
                        <td><?= $row['nombres'] ? $row['nombres'].' '.$row['apellidos'] : 'No registrado' ?></td>
                        <td><?= $row['dni'] ?? '-' ?></td>
                        <td><?= htmlspecialchars($row['descripcion']) ?></td>
                        <td><?= $row['fecha_hallazgo'] ?></td>
                        <td><?= $row['entregado'] ? '✅ Sí' : '❌ No' ?></td>
                        <td><?= htmlspecialchars($row['observaciones'] ?? '-') ?></td>
                        <td class="acciones">
                           <a class="btn btn-editar" href="editar.php?id=<?= $row['id'] ?>">✏️ Editar</a>
                           <a class="btn btn-eliminar" href="eliminar.php?id=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar esta venta?')">🗑 Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8">No hay objetos registrados.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="acciones">
            <a href="agregar.php" class="btn btn-agregar">➕ Registrar nuevo objeto</a>
            <a href="../index.php" class="btn btn-volver">⬅ Volver al inicio</a>
        </div>
    </div>

    <?php include("../includes/footer.php"); ?>
</body>
</html>


