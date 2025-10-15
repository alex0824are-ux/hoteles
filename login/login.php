<?php
session_start();
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && hash('sha256', $password) === $user['password_hash']) {
        $_SESSION['usuario'] = $user['usuario'];

        // Mostramos pantalla animada con audio
        echo '
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Bienvenido</title>
            <link rel="stylesheet" href="../assets/css/style.css">
            <style>
                body {
                    background: linear-gradient(135deg, var(--color-secundario), var(--color-primario));
                    height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    color: #fff;
                    overflow: hidden;
                    font-family: "Segoe UI", sans-serif;
                }

                .bienvenida-container {
                    text-align: center;
                    animation: fadeIn 1s ease-out;
                }

                .checkmark {
                    font-size: 80px;
                    color: #2ecc71;
                    animation: pop 0.6s ease-out;
                }

                h2 {
                    margin-top: 20px;
                    font-size: 26px;
                    color: #fff;
                    animation: slideUp 1s ease-out;
                }

                p {
                    margin-top: 10px;
                    color: #ccc;
                    font-size: 16px;
                }

                @keyframes fadeIn {
                    from { opacity: 0; transform: scale(0.9); }
                    to { opacity: 1; transform: scale(1); }
                }

                @keyframes slideUp {
                    from { transform: translateY(30px); opacity: 0; }
                    to { transform: translateY(0); opacity: 1; }
                }

                @keyframes pop {
                    0% { transform: scale(0); }
                    70% { transform: scale(1.2); }
                    100% { transform: scale(1); }
                }
            </style>
        </head>
        <body>
            <div class="bienvenida-container">
                <div class="checkmark">✔</div>
                <h2>¡Bienvenido, ' . htmlspecialchars($user['usuario']) . '!</h2>
                <p>Acceso concedido. Redirigiendo al sistema...</p>
                <audio id="vozAudio" src="../assets/sounds/voz.mp3" autoplay></audio>
            </div>

            <script>
                const audio = document.getElementById("vozAudio");
                if (audio) {
                    audio.addEventListener("ended", () => {
                        window.location.href = "../index.php";
                    });
                    // Redirección de respaldo por si el audio no se reproduce
                    setTimeout(() => {
                        window.location.href = "../index.php";
                    }, 5000);
                } else {
                    window.location.href = "../index.php";
                }
            </script>
        </body>
        </html>';
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Hotel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">

    <form method="post" class="login-form">
        <h2>Ingreso al Sistema</h2>
        <label>Usuario</label>
        <input type="text" name="usuario" required>
        <label>Contraseña</label>
        <input type="password" name="password" required>
        <button type="submit" class="btn-login">Ingresar</button>
        <?php if (isset($error)) echo "<p>$error</p>"; ?>
    </form>

</body>
</html>
