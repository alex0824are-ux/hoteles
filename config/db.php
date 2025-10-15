<?php
$host = "localhost";
$user = "root"; // tu usuario MySQL
$pass = "";     // tu contraseña MySQL (en XAMPP por defecto está vacío)
$db   = "hotel_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
?>
