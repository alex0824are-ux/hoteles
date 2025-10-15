<?php
session_start();
include("../config/db.php");

// Punto de corte del cierre de caja
$ultimo_id = $_SESSION['ultimo_id_cierre_productos'] ?? 0;

// Consultar ventas desde el último cierre
$sql = "SELECT s.nombre AS producto, p.cantidad, p.precio, p.total, 
               p.metodo_pago, p.fecha
        FROM productos p
        INNER JOIN stock s ON p.id_stock = s.id
        WHERE p.id > $ultimo_id
        ORDER BY p.fecha DESC";
$result = $conn->query($sql);

// Encabezados Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=ventas_productos.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Imprimir cabecera de la tabla
echo "Producto\tCantidad\tPrecio Unitario\tTotal\tMétodo de Pago\tFecha\n";

// Inicializar totales
$totales = [
    "efectivo" => 0,
    "visa"     => 0,
    "yape"     => 0,
    "plin"     => 0,
    "total"    => 0
];

// Datos
while ($row = $result->fetch_assoc()) {
    echo "{$row['producto']}\t{$row['cantidad']}\t{$row['precio']}\t{$row['total']}\t{$row['metodo_pago']}\t{$row['fecha']}\n";

    $metodo = strtolower($row['metodo_pago']);
    if (isset($totales[$metodo])) {
        $totales[$metodo] += $row['total'];
    }
    $totales['total'] += $row['total'];
}

// Totales al final
echo "\nTotales:\n";
echo "Efectivo\t{$totales['efectivo']}\n";
echo "Visa\t{$totales['visa']}\n";
echo "Yape\t{$totales['yape']}\n";
echo "Plin\t{$totales['plin']}\n";
echo "TOTAL\t{$totales['total']}\n";
exit();
