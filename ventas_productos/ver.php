<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Tomar el último ID guardado en la tabla de cierres_productos
$sqlCierre = "SELECT ultimo_id_producto FROM cierres_productos ORDER BY id DESC LIMIT 1";
$resCierre = $conn->query($sqlCierre);
$rowCierre = $resCierre->fetch_assoc();
$ultimo_id = $rowCierre['ultimo_id_producto'] ?? 0;

// Consultar todas las ventas posteriores al último cierre
$sql = "SELECT p.id, s.nombre AS producto, p.cantidad, p.precio, p.total, 
               p.metodo_pago, p.fecha
        FROM productos p
        INNER JOIN stock s ON p.id_stock = s.id
        WHERE p.id > ?
        ORDER BY p.fecha DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $ultimo_id);
$stmt->execute();
$result = $stmt->get_result();

// Inicializar totales
$totales = [
    "efectivo" => 0,
    "visa" => 0,
    "yape" => 0,
    "plin" => 0,
    "total" => 0
];

$ventas = [];
while ($row = $result->fetch_assoc()) {
    $ventas[] = $row;
    $metodo = strtolower($row['metodo_pago']);
    if (isset($totales[$metodo])) {
        $totales[$metodo] += $row['total'];
    }
    $totales['total'] += $row['total'];
}

// Guardar en sesión
$_SESSION['totales_productos'] = $totales;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Ventas de Productos</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>
    <?php include("../includes/navbar.php"); ?>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="msg-success">
            <?= $_SESSION['mensaje'] ?>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <h2>📦 Registro de Ventas de Productos</h2>

    <?php if (isset($_SESSION['msg'])): ?>
        <p class="msg-success"><?= $_SESSION['msg']; ?></p>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <table class="tabla">
        <thead>
            <tr>
                <th>#</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Total</th>
                <th>Método de Pago</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($ventas) > 0): ?>
            <?php $n=1; foreach ($ventas as $row): ?>
                <tr>
                    <td><?= $n++ ?></td>
                    <td><?= htmlspecialchars($row['producto']) ?></td>
                    <td><?= $row['cantidad'] ?></td>
                    <td><?= number_format($row['precio'], 2) ?></td>
                    <td><?= number_format($row['total'], 2) ?></td>
                    <td><?= ucfirst($row['metodo_pago']) ?></td>
                    <td><?= $row['fecha'] ?></td>
                    <td>
                            <a class="btn btn-editar" href="editar.php?id=<?= $row['id'] ?>">✏️ Editar</a>
                            <a class="btn btn-eliminar" href="eliminar.php?id=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar esta venta?')">🗑 Eliminar</a>
                    </td>
                    
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="8">No hay ventas registradas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
 <div class="totales-caja">
            <h3>Totales de Caja</h3>
            <div class="totales-grid">
                <input type="text" readonly value="💵 Efectivo: S/ <?= number_format($totales['efectivo'], 2) ?>">
                <input type="text" readonly value="💳 Visa: S/ <?= number_format($totales['visa'], 2) ?>">
                <input type="text" readonly value="📱 Yape: S/ <?= number_format($totales['yape'], 2) ?>">
                <input type="text" readonly value="📲 Plin: S/ <?= number_format($totales['plin'], 2) ?>">
                <input type="text" readonly class="total-final" value="💰 Total: S/ <?= number_format($totales['total'], 2) ?>">
            </div>
        </div>
   <div class="botones">
    <a href="agregar.php" class="btn btn-editar">➕ Nueva Venta</a>
    <a href="excel.php" class="btn btn-agregar">📊 Exportar a Excel</a>
    <a href="cerrar_caja.php" class="btn btn-volver" onclick="return confirm('¿Seguro que deseas cerrar caja?')">🧾 Cerrar Caja</a>
</div>

<p><a href="../index.php" class="btn btn-volver">⬅ Volver al Inicio</a></p>

    <?php include("../includes/footer.php"); ?>
</body>
</html>


