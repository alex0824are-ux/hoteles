<?php
include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

$resultado = $conn->query("SELECT * FROM habitaciones ORDER BY numero_habitacion ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Habitaciones</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="contenido-principal">
    <h2 style="text-align:center;">🏨 Lista de Habitaciones</h2>

    <div style="text-align:center; margin: 20px 0;">
        <a href="agregar_habitaciones.php" class="btn btn-agregar">➕ Agregar Habitación</a>
    </div>

    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Número</th>
                    <th>Precio</th>
                    <th>Método Pago</th>
                    <th>Tiempo (hrs)</th>
                    <th>Estado</th>
                    <th>Características</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= $fila["id"] ?></td>
                        <td><?= htmlspecialchars($fila["numero_habitacion"]) ?></td>
                        <td>S/ <?= number_format($fila["precio"], 2) ?></td>
                        <td>
                            <span class="pago <?= htmlspecialchars($fila["metodo_pago"]) ?>">
                                <?= ucfirst(htmlspecialchars($fila["metodo_pago"])) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($fila["tiempo_horas"]) ?></td>
                        <td>
                            <span class="estado <?= htmlspecialchars($fila["estado"]) ?>">
                                <?= ucfirst(htmlspecialchars($fila["estado"])) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($fila["caracteristicas"]) ?></td>
                        <td>
                            <a href="editar_habitacion.php?id=<?= $fila["id"] ?>" class="btn btn-editar">✏️ Editar</a>
                            <a href="eliminar_habitacion.php?id=<?= $fila["id"] ?>" class="btn btn-eliminar"
                               onclick="return confirm('¿Seguro que deseas eliminar esta habitación?');">
                               🗑️ Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div style="text-align:center; margin-top: 25px;">
        <a href="../index.php" class="btn btn-volver">↩️ Volver al Inicio</a>
    </div>
</main>

<?php include("../includes/footer.php"); ?>
</body>
</html>

