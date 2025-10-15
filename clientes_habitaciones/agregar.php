<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

// 🔹 1. Obtener lista de habitaciones disponibles
$sql = "SELECT * FROM habitaciones WHERE estado = 'disponible'";
$result = $conn->query($sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_habitacion = $_POST["id_habitacion"];
    $nombre        = $_POST["nombre"];
    $apellidos     = $_POST["apellidos"];
    $dni           = $_POST["dni"];
    $tiempo_horas  = $_POST["tiempo_horas"];
    $metodo_pago   = $_POST["metodo_pago"];
    $precio        = $_POST["precio"];

    // 2️⃣ Buscar cliente por DNI o registrar nuevo
    $sql_buscar = "SELECT id FROM clientes WHERE dni = ?";
    $stmt = $conn->prepare($sql_buscar);
    $stmt->bind_param("s", $dni);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $row_cliente = $res->fetch_assoc();
        $cliente_id = $row_cliente["id"];
    } else {
        $sql_cliente = "INSERT INTO clientes (nombres, apellidos, dni, fecha_hora) 
                        VALUES (?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql_cliente);
        $stmt->bind_param("sss", $nombre, $apellidos, $dni);
        $stmt->execute();
        $cliente_id = $stmt->insert_id;
    }

    // 3️⃣ Insertar en cliente_habitacion con estado "ocupada"
    $sql_rel = "INSERT INTO cliente_habitacion 
        (cliente_id, habitacion_id, fecha_inicio, tiempo_horas, precio, metodo_pago, fecha_fin, estado) 
        VALUES (?, ?, NOW(), ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? HOUR), 'ocupada')";

    $stmt2 = $conn->prepare($sql_rel);
    $stmt2->bind_param("iiidsi", 
        $cliente_id, 
        $id_habitacion, 
        $tiempo_horas, 
        $precio, 
        $metodo_pago, 
        $tiempo_horas
    );
    $stmt2->execute();

    // 4️⃣ Actualizar estado de la habitación
    $sql_habitacion = "UPDATE habitaciones SET estado = 'ocupada' WHERE id = ?";
    $stmt3 = $conn->prepare($sql_habitacion);
    $stmt3->bind_param("i", $id_habitacion);
    $stmt3->execute();

    // 5️⃣ Mensaje o redirección con animación o sonido
    echo "
    <html>
        <head>
            <meta charset='UTF-8'>
            <title>Registrando...</title>
            <style>
                body {
                    background: linear-gradient(135deg, #1e90ff, #00bfff);
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    color: white;
                    font-family: Arial, sans-serif;
                    flex-direction: column;
                }
                .mensaje {
                    font-size: 28px;
                    font-weight: bold;
                    animation: fadeIn 1.5s ease-in-out;
                }
                @keyframes fadeIn {
                    from {opacity: 0; transform: scale(0.8);}
                    to {opacity: 1; transform: scale(1);}
                }
            </style>
        </head>
        <body>
            <div class='mensaje'>✅ Registro exitoso. Redirigiendo...</div>
            <audio autoplay>
                <source src='../assets/sounds/registro.mp3' type='audio/mpeg'>
            </audio>
            <script>
                setTimeout(() => {
                    window.location.href = 'ver.php';
                }, 2500);
            </script>
        </body>
    </html>
    ";
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Cliente en Habitación</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?>  

<div class="formulario">
    <h2>Registrar Cliente en Habitación</h2>
    <form method="POST">
        <div class="form-grid">
            
            <!-- Datos del cliente -->
            <div class="form-section">
                <h3>Datos del Cliente</h3>
                <label>Nombre:</label>
                <input type="text" name="nombre" required>

                <label>Apellidos:</label>
                <input type="text" name="apellidos" required>

                <label>DNI:</label>
                <input type="text" name="dni" required>
            </div>

            <!-- Datos de la habitación -->
            <div class="form-section">
                <h3>Datos de la Habitación</h3>
                <label>Seleccionar Habitación:</label>
                <select name="id_habitacion" required>
                    <option value="">-- Seleccione --</option>
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <option value="<?= $row['id'] ?>">
                            Habitación <?= htmlspecialchars($row['numero_habitacion']) ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Precio:</label>
                <input type="number" name="precio" step="0.01" required>

                <label>Método de Pago:</label>
                <select name="metodo_pago" required>
                    <option value="efectivo">Efectivo</option>
                    <option value="visa">Visa</option>
                    <option value="yape">Yape</option>
                    <option value="plin">Plin</option>
                </select>

                <label>Tiempo (horas):</label>
                <input type="number" name="tiempo_horas" min="1" required>
            </div>
        </div>

        <br>
        <button type="submit">Registrar Cliente</button>
    </form>

    <div>
        <a href="ver.php" class="btn btn-volver">⬅ Volver a habitaciones</a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>  
</body>
</html>







