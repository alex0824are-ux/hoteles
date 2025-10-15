<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

$clientes = [];
$habitaciones = [];
$objetos = [];

if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
    $busqueda = trim($_GET['busqueda']);

    // Buscar por DNI exacto
    $stmt = $conn->prepare("SELECT * FROM clientes WHERE dni = ?");
    $stmt->bind_param("s", $busqueda);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $clientes[] = $result->fetch_assoc();
    } else {
        // Buscar por nombre o apellido (LIKE)
        $like = "%" . $busqueda . "%";
        $stmt = $conn->prepare("SELECT * FROM clientes WHERE nombres LIKE ? OR apellidos LIKE ?");
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $clientes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    $stmt->close();

    // Si solo hay un cliente encontrado, cargar detalles
    if (count($clientes) == 1) {
        $cliente_id = $clientes[0]['id'];

        // Habitaciones
        $sql = "SELECT h.numero_habitacion, ch.fecha_inicio, ch.fecha_fin, ch.precio, ch.metodo_pago
                FROM cliente_habitacion ch
                INNER JOIN habitaciones h ON ch.habitacion_id = h.id
                WHERE ch.cliente_id = ?
                ORDER BY ch.fecha_inicio DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $cliente_id);
        $stmt->execute();
        $habitaciones = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        // Objetos perdidos
        $sql = "SELECT descripcion, fecha_hallazgo, entregado, observaciones
                FROM objetos_perdidos
                WHERE cliente_id = ?
                ORDER BY fecha_hallazgo DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $cliente_id);
        $stmt->execute();
        $objetos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Cliente</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?>  

    <main class="contenido-principal">
        <h2>🔍 Búsqueda de Cliente</h2>

        <div class="formulario">
            <form method="get" action="buscar.php">
                <input type="text" name="busqueda" placeholder="Ingrese DNI, nombre o apellido" value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
                <button type="submit" class="btn btn-buscar">Buscar</button>
            </form>
        </div>

        <?php if (count($clientes) > 1): ?>
            <h3>👥 Resultados de la búsqueda</h3>
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>DNI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td><?= $c['nombres'] . " " . $c['apellidos'] ?></td>
                            <td><?= $c['dni'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p>👉 Si hay más de un cliente, refine la búsqueda con DNI.</p>

        <?php elseif (count($clientes) == 1): ?>
            <h3>👤 Datos del Cliente</h3>
            <p><strong>Nombre:</strong> <?= $clientes[0]['nombres'] . " " . $clientes[0]['apellidos'] ?></p>
            <p><strong>DNI:</strong> <?= $clientes[0]['dni'] ?></p>

            <h3>🏨 Habitaciones Ocupadas</h3>
            <?php if (count($habitaciones) > 0): ?>
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Habitación</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Precio</th>
                            <th>Método de Pago</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($habitaciones as $h): ?>
                            <tr>
                                <td><?= $h['numero_habitacion'] ?></td>
                                <td><?= $h['fecha_inicio'] ?></td>
                                <td><?= $h['fecha_fin'] ?></td>
                                <td><?= number_format($h['precio'], 2) ?></td>
                                <td><?= ucfirst($h['metodo_pago']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>❌ No hay registros de habitaciones.</p>
            <?php endif; ?>

            <h3>📦 Objetos Perdidos</h3>
            <?php if (count($objetos) > 0): ?>
                <table class="tabla">
                    <thead>
                        <tr>
                            <th>Descripción</th>
                            <th>Fecha Hallazgo</th>
                            <th>Entregado</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($objetos as $o): ?>
                            <tr>
                                <td><?= htmlspecialchars($o['descripcion']) ?></td>
                                <td><?= $o['fecha_hallazgo'] ?></td>
                                <td><?= $o['entregado'] ? '✅ Sí' : '❌ No' ?></td>
                                <td><?= htmlspecialchars($o['observaciones'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>❌ No se encontraron objetos perdidos registrados.</p>
            <?php endif; ?>

        <?php elseif (isset($_GET['busqueda'])): ?>
            <p style="color:red;">⚠️ No se encontró ningún cliente con esa búsqueda.</p>
        <?php endif; ?>

        <div class="acciones">
            <a href="../index.php" class="btn btn-volver">⬅ Salir</a>
        </div>
    </main>

    <?php include("../includes/footer.php"); ?>  
</body>
</html>

