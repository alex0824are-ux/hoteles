<?php
session_start();
include("../config/db.php");

// Último ID guardado al cerrar caja
$ultimo_id = $_SESSION['ultimo_id_cierre'] ?? 0;

// Consultar todas las ventas posteriores al último cierre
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

// Encabezados para Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=ventas.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Tabla en Excel
echo "<table border='1'>";
echo "<tr>
        <th>#</th>
        <th>Cliente</th>
        <th>DNI</th>
        <th>Habitación</th>
        <th>Precio</th>
        <th>Método de Pago</th>
        <th>Fecha Inicio</th>
        <th>Fecha Fin</th>
      </tr>";

if (count($ventas) > 0) {
    $contador = 1;
    foreach ($ventas as $row) {
        echo "<tr>";
        echo "<td>" . $contador++ . "</td>";
        echo "<td>" . $row['nombres'] . " " . $row['apellidos'] . "</td>";
        echo "<td>" . $row['dni'] . "</td>";
        echo "<td>" . $row['numero_habitacion'] . "</td>";
        echo "<td>" . number_format($row['precio'], 2) . "</td>";
        echo "<td>" . ucfirst($row['metodo_pago']) . "</td>";
        echo "<td>" . $row['fecha_inicio'] . "</td>";
        echo "<td>" . $row['fecha_fin'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>No hay ventas registradas.</td></tr>";
}
echo "</table>";

// Totales
echo "<br><table border='1'>";
echo "<tr><th colspan='2'>Totales de Caja</th></tr>";
echo "<tr><td>Efectivo</td><td>" . number_format($totales['efectivo'], 2) . "</td></tr>";
echo "<tr><td>Visa</td><td>" . number_format($totales['visa'], 2) . "</td></tr>";
echo "<tr><td>Yape</td><td>" . number_format($totales['yape'], 2) . "</td></tr>";
echo "<tr><td>Plin</td><td>" . number_format($totales['plin'], 2) . "</td></tr>";
echo "<tr><td><b>Total</b></td><td><b>" . number_format($totales['total'], 2) . "</b></td></tr>";
echo "</table>";
?>


