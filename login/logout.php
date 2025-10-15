<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hasta pronto</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url("../assets/img/fondo.jpg") no-repeat center center fixed;
            background-size: cover;
            font-family: "Segoe UI", sans-serif;
            overflow: hidden;
        }

        .logout-container {
            background: rgba(0, 0, 0, 0.75);
            border-radius: 20px;
            padding: 50px 60px;
            text-align: center;
            color: #fff;
            box-shadow: 0 8px 25px rgba(0,0,0,0.6);
            animation: fadeIn 1.5s ease, floatUp 3s ease-in-out infinite;
        }

        .logout-container h1 {
            font-size: 34px;
            color: #e74c3c;
            text-shadow: 0 0 15px rgba(231,76,60,0.6);
            margin-bottom: 20px;
            animation: fadeText 2s ease forwards;
        }

        .logout-container p {
            font-size: 20px;
            color: #f1f1f1;
            margin-bottom: 10px;
        }

        .emoji {
            font-size: 50px;
            margin-top: 15px;
            animation: wave 1.5s ease-in-out infinite;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes floatUp {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        @keyframes fadeText {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(15deg); }
        }

        .redirect {
            font-size: 14px;
            color: #bbb;
            margin-top: 15px;
            opacity: 0.8;
        }
    </style>
    <script>
        // Reproducir sonido al cargar la página
        window.addEventListener("DOMContentLoaded", () => {
            const audio = new Audio("../assets/sounds/adios.mp3");
            audio.volume = 0.8;
            audio.play().catch(() => {
                console.log("El navegador bloqueó la reproducción automática.");
            });
        });

        // Redirigir automáticamente después de 4 segundos
        setTimeout(() => {
            window.location.href = "login.php";
        }, 4000);
    </script>
</head>
<body>
    <div class="logout-container">
        <h1>¡Gracias por su visita!</h1>
        <p>Esperamos verlo pronto de nuevo 🏨</p>
        <div class="emoji">👋</div>
        <p class="redirect">Redirigiendo al inicio de sesión...</p>
    </div>
</body>
</html>
