<?php
include("./config/db.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Habitaciones</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <style>
        body {
            background: url("./assets/img/fondo.jpg") no-repeat center center fixed;
            background-size: cover;
            font-family: "Segoe UI", sans-serif;
            color: #fff;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
            color: #fff;
            text-shadow: 0 2px 5px rgba(0,0,0,0.5);
        }

        /* GRID con 5 por fila */
        .habitaciones-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 25px;
            padding: 40px;
            justify-items: center;
        }

        .habitacion-card {
            background: rgba(0, 0, 0, 0.65);
            border-radius: 15px;
            padding: 25px;
            width: 220px;
            text-align: center;
            position: relative;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            cursor: pointer;
            overflow: visible;
        }

        .habitacion-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 25px rgba(255, 255, 255, 0.2);
        }

        .estado-disponible { border-top: 6px solid #2ecc71; }
        .estado-ocupada { border-top: 6px solid #e74c3c; }
        .estado-limpieza { border-top: 6px solid #f1c40f; }

        .habitacion-numero {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #fff;
        }

        .icono-llave {
            font-size: 45px;
            color: #f1c40f;
            transition: transform 0.4s ease;
            display: inline-block;
        }

        .icono-llave:hover {
            transform: rotate(25deg) scale(1.1);
        }

        /* Tooltip animado tipo burbuja flotante */
        .tooltip {
            visibility: hidden;
            opacity: 0;
            background: rgba(40, 40, 40, 0.92);
            color: #fff;
            border-radius: 12px;
            padding: 14px 16px;
            position: absolute;
            z-index: 10;
            bottom: 75px;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            width: 250px;
            text-align: left;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            font-size: 14px;
            line-height: 1.5;
            transition: all 0.4s ease;
            animation: flotar 3s ease-in-out infinite;
        }

        .habitacion-card:hover .tooltip {
            visibility: visible;
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .tooltip::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -8px;
            border-width: 8px;
            border-style: solid;
            border-color: rgba(40, 40, 40, 0.92) transparent transparent transparent;
        }

        /* Animación de rebote flotante */
        @keyframes flotar {
            0%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            50% {
                transform: translateX(-50%) translateY(-5px);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .habitaciones-container {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                padding: 20px;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include("./includes/header.php"); ?>
    <?php include("./includes/navbar.php"); ?>

    <h2>🏨 Habitaciones del Hotel</h2>

    <div class="habitaciones-container">
        <?php
        $sql = "SELECT * FROM habitaciones ORDER BY numero_habitacion ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $estadoClass = "estado-" . strtolower($row["estado"]);
                echo '
                <div class="habitacion-card '.$estadoClass.'">
                    <div class="habitacion-numero">Habitación '.$row["numero_habitacion"].'</div>
                    <div class="icono-llave">🔑</div>
                    <div class="tooltip">
                        <strong>Características:</strong><br>
                        '.nl2br(htmlspecialchars($row["caracteristicas"])).'
                    </div>
                </div>';
            }
        } else {
            echo "<p style='text-align:center;'>No hay habitaciones registradas.</p>";
        }
        ?>
    </div>

    <?php include("./includes/footer.php"); ?>
</body>
</html>










