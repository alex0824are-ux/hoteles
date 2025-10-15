<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login/login.php");
    exit();
}

include("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cliente_id   = !empty($_POST['cliente_id']) ? intval($_POST['cliente_id']) : null;
    $descripcion  = trim($_POST['descripcion']);
    $observaciones = !empty($_POST['observaciones']) ? trim($_POST['observaciones']) : null;

    if (!empty($descripcion)) {
        $sql = "INSERT INTO objetos_perdidos (cliente_id, descripcion, observaciones) 
                VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $cliente_id, $descripcion, $observaciones);

        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "✅ Objeto perdido registrado correctamente.";
            header("Location: ver.php");
            exit();
        } else {
            $error = "❌ Error al registrar el objeto perdido: " . $conn->error;
        }
    } else {
        $error = "⚠️ La descripción es obligatoria.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Objeto Perdido</title>
     <link rel="stylesheet" type="text/css" href="../assets/css/style.css"> 
</head>
<body>
    <?php include("../includes/header.php"); ?>  
    <?php include("../includes/navbar.php"); ?>  
    <h2 style="text-align:center;">➕ Registrar Objeto Perdido</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="post" class="formulario">
        <label for="cliente_id">Cliente (opcional)</label>
        <select name="cliente_id">
            <option value="">-- Seleccionar cliente --</option>
            <?php
            $res = $conn->query("SELECT id, dni, nombres, apellidos FROM clientes ORDER BY nombres ASC");
            while ($c = $res->fetch_assoc()):
            ?>
                <option value="<?= $c['id'] ?>">
                    <?= $c['dni'] ?> - <?= $c['nombres'] ?> <?= $c['apellidos'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="descripcion">Descripción *</label>
        <textarea name="descripcion" required></textarea>

        <label for="observaciones">Observaciones</label>
        <textarea name="observaciones"></textarea>

        <button type="submit">💾 Guardar</button>
    </form>

    <p style="text-align:center;">
        <a href="ver.php" class="btn btn-volver">⬅ Volver al listado</a>
    </p>
        <?php include("../includes/footer.php"); ?>  
</body>
</html>

