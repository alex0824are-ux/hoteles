<?php
include("../config/db.php");

if (isset($_POST['habitacion_id'])) {
    $habitacion_id = intval($_POST['habitacion_id']);

    // 1️⃣ Poner la habitación como disponible
    $sql1 = "UPDATE habitaciones SET estado = 'disponible' WHERE id = $habitacion_id";

    // 2️⃣ Actualizar el registro del cliente en cliente_habitacion
    //    Se marca como finalizado y se registra la hora actual como fecha_fin
    $sql2 = "UPDATE cliente_habitacion 
             SET estado = 'finalizado', fecha_fin = NOW()
             WHERE habitacion_id = $habitacion_id AND estado != 'finalizado'";

    if ($conn->query($sql1) && $conn->query($sql2)) {
        echo "ok";
    } else {
        echo "error_sql: " . $conn->error;
    }
}
?>



















