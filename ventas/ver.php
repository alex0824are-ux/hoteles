<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// Obtener último ID guardado en cierres
$res = $conn->query("SELECT ultimo_id_venta FROM cierres_habitaciones ORDER BY id DESC LIMIT 1");
$row = $res->fetch_assoc();
$ultimo_id = $row['ultimo_id_venta'] ?? 0;

// Consultar ventas posteriores al último cierre
$sql = "SELECT ch.id, c.nombres, c.apellidos, c.dni, h.numero_habitacion, 
               ch.precio, ch.metodo_pago, ch.fecha_inicio, ch.fecha_fin
        FROM cliente_habitacion ch
        INNER JOIN clientes c ON ch.cliente_id = c.id
        INNER JOIN habitaciones h ON ch.habitacion_id = h.id
        WHERE ch.id > $ultimo_id
        ORDER BY ch.fecha_inicio DESC";
$result = $conn->query($sql);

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
        $totales[$metodo] += $row['precio'];
    }
    $totales['total'] += $row['precio'];
}

$_SESSION['totales'] = $totales;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Ventas</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?>  

    <main class="contenido-principal">
        <h2>📒 Registro de Ventas</h2>

        <table class="tabla">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>DNI</th>
                    <th>Habitación</th>
                    <th>Precio</th>
                    <th>Método de Pago</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($ventas) > 0): ?>
                <?php $contador = 1; ?>
                <?php foreach ($ventas as $row): ?>
                    <tr>
                        <td><?= $contador++ ?></td>
                        <td><?= htmlspecialchars($row['nombres'] . " " . $row['apellidos']) ?></td>
                        <td><?= htmlspecialchars($row['dni']) ?></td>
                        <td><?= htmlspecialchars($row['numero_habitacion']) ?></td>
                        <td>S/ <?= number_format($row['precio'], 2) ?></td>
                        <td><?= ucfirst(htmlspecialchars($row['metodo_pago'])) ?></td>
                        <td><?= htmlspecialchars($row['fecha_inicio']) ?></td>
                        <td><?= htmlspecialchars($row['fecha_fin']) ?></td>
                        <td>
                            <a class="btn btn-editar" href="editar.php?id=<?= $row['id'] ?>">✏️ Editar</a>
                            <a class="btn btn-eliminar" href="eliminar.php?id=<?= $row['id'] ?>" onclick="return confirm('¿Eliminar esta venta?')">🗑 Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="9">No hay ventas registradas.</td></tr>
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

        <div class="botones-acciones">
            <a href="excel.php" class="btn btn-excel">📊 Exportar a Excel</a>
            <a href="cerrar_caja.php" class="btn btn-cerrar" onclick="return confirm('¿Seguro que deseas cerrar caja?')">🧾 Cerrar Caja</a>
            <a href="../clientes_habitaciones/ver.php" class="btn btn-volver">⬅ Volver a Habitaciones</a>
        </div>
    </main>

    <?php include("../includes/footer.php"); ?> 
</body>
</html>







