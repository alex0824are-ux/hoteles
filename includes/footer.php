<?php
// Cargar config.json solo para datos del hotel
$configFile = __DIR__ . "/../configuracion/config.json";
$config = json_decode(file_get_contents($configFile), true);
?>
<footer class="site-footer">
    <p><?= htmlspecialchars($config['direccion']) ?> | 
       Tel: <?= htmlspecialchars($config['telefono']) ?> | 
       Email: <?= htmlspecialchars($config['email']) ?></p>
    <p>&copy; <?= date("Y") ?> <?= htmlspecialchars($config['nombre_hotel']) ?>. Todos los derechos reservados.</p>
</footer>






