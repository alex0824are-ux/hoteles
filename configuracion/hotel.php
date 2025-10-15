<?php
session_start();

// Ruta al archivo de configuración
$configFile = __DIR__ . "/config.json";

// Leer configuración actual
$config = json_decode(file_get_contents($configFile), true);

// Guardar cambios si se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $config['nombre_hotel'] = $_POST['nombre_hotel'];
    $config['direccion'] = $_POST['direccion'];
    $config['telefono'] = $_POST['telefono'];
    $config['email'] = $_POST['email'];

    file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    $_SESSION['mensaje'] = "✅ Configuración actualizada.";
    header("Location: hotel.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configuración del Hotel</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?>  

    <div class="formulario">
        <h2>⚙️ Configuración del Hotel</h2>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="msg"><?= $_SESSION['mensaje']; ?></div>
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <form method="post">
            <label>Nombre del Hotel:</label>
            <input type="text" name="nombre_hotel" value="<?= htmlspecialchars($config['nombre_hotel']) ?>" required>

            <label>Dirección:</label>
            <input type="text" name="direccion" value="<?= htmlspecialchars($config['direccion']) ?>">

            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?= htmlspecialchars($config['telefono']) ?>">

            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($config['email']) ?>">

            <button type="submit" class="btn btn-guardar">💾 Guardar</button>
        </form>

        <div class="acciones">
            <a href="apariencia.php" class="btn btn-apariencia">🎨 Configurar Apariencia</a>
            <a href="../index.php" class="btn btn-volver">⬅ Volver al inicio</a>
        </div>
    </div>

    <?php include("../includes/footer.php"); ?> 
</body>
</html>
