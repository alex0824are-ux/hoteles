<?php
// Cargar configuración del hotel desde config.json
$configFile = __DIR__ . "/../configuracion/config.json";
$config = json_decode(file_get_contents($configFile), true);
?>

<header class="site-header">
    <h1><?= htmlspecialchars($config['nombre_hotel']) ?></h1>
</header>


